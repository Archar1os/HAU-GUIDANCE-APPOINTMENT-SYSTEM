<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\CounselorAssignment;
use App\Models\AuditLog;
use App\Models\Notification;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HeadController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->input('filter', 'all');
        $year = $request->input('year');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $baseQuery = Appointment::query();
        $dateLabel = "All Time";

        // Date Filtering Logic
        if ($startDate && $endDate) {
            $baseQuery->whereBetween('scheduled_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $filter = 'custom';
            $dateLabel = \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' to ' . \Carbon\Carbon::parse($endDate)->format('M d, Y');
        } elseif ($year) {
            $baseQuery->whereYear('scheduled_at', $year);
            $filter = 'year';
            $dateLabel = "Year " . $year;
        } elseif ($filter === 'today') {
            $baseQuery->whereDate('scheduled_at', \Carbon\Carbon::today());
            $dateLabel = "Today (" . \Carbon\Carbon::today()->format('M d, Y') . ")";
        } elseif ($filter === 'week') {
            $baseQuery->whereBetween('scheduled_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
            $dateLabel = "This Week";
        } elseif ($filter === 'month') {
            $baseQuery->whereBetween('scheduled_at', [\Carbon\Carbon::now()->startOfMonth(), \Carbon\Carbon::now()->endOfMonth()]);
            $dateLabel = "This Month";
        }

        // Filtered Stats
        $totalAppointments    = (clone $baseQuery)->count();
        $pendingAppointments  = (clone $baseQuery)->where('status', 'Pending')->count();
        $urgentCases          = (clone $baseQuery)->where('is_urgent', 1)->whereNotIn('status', ['Completed', 'Cancelled'])->count();
        $totalCounselors      = User::where('role', 'counselor')->count(); // Global stat
        $totalStudents        = User::where('role', 'student')->count();   // Global stat

        // Counselors with filtered appointment counts
        $counselors = User::where('role', 'counselor')->get()->map(function ($c) use ($baseQuery) {
            $c->appointments_count = (clone $baseQuery)->where('counselor_user_id', $c->id)->count();
            return $c;
        });

        $currentAssignments = CounselorAssignment::whereNull('effective_to')
            ->latest('effective_from')
            ->get()
            ->keyBy('counselor_user_id');

        // Filtered recent appointments
        $recentAppointments = (clone $baseQuery)->with(['student', 'counselor'])
            ->latest()
            ->take(5)
            ->get();

        return view('head.dashboard', compact(
            'totalAppointments', 'pendingAppointments', 'urgentCases',
            'totalCounselors', 'totalStudents', 'counselors',
            'currentAssignments', 'recentAppointments',
            'filter', 'year', 'startDate', 'endDate', 'dateLabel'
        ));
    }

    public function appointments(Request $request)
    {
        $query = Appointment::with(['student', 'counselor']);
        
        $filter = $request->input('filter', 'all');
        $year = $request->input('year');
        $startDate = $request->input('date_from');
        $endDate = $request->input('date_to');
        $dateLabel = "All Time";

        // Date Filtering Logic
        if ($startDate && $endDate) {
            $query->whereBetween('scheduled_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            $filter = 'custom';
            $dateLabel = \Carbon\Carbon::parse($startDate)->format('M d, Y') . ' to ' . \Carbon\Carbon::parse($endDate)->format('M d, Y');
        } elseif ($year) {
            $query->whereYear('scheduled_at', $year);
            $filter = 'year';
            $dateLabel = "Year " . $year;
        } elseif ($filter === 'today') {
            $query->whereDate('scheduled_at', \Carbon\Carbon::today());
            $dateLabel = "Today";
        } elseif ($filter === 'week') {
            $query->whereBetween('scheduled_at', [\Carbon\Carbon::now()->startOfWeek(), \Carbon\Carbon::now()->endOfWeek()]);
            $dateLabel = "This Week";
        } elseif ($filter === 'month') {
            $query->whereBetween('scheduled_at', [\Carbon\Carbon::now()->startOfMonth(), \Carbon\Carbon::now()->endOfMonth()]);
            $dateLabel = "This Month";
        }

        // Apply additional filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('counselor_id')) {
            $query->where('counselor_user_id', $request->counselor_id);
        }

        // Clone query for stats before pagination
        $statsQuery = clone $query;
        $totalFound = $statsQuery->count();
        $pendingFound = (clone $statsQuery)->where('status', 'Pending')->count();
        $completedFound = (clone $statsQuery)->where('status', 'Completed')->count();
        $cancelledFound = (clone $statsQuery)->where('status', 'Cancelled')->count();

        $appointments = $query->orderByDesc('scheduled_at')->paginate(20)->withQueryString();
        $counselors   = User::where('role', 'counselor')->get();

        return view('head.appointments', compact(
            'appointments', 'counselors', 'filter', 'year', 'startDate', 'endDate', 'dateLabel',
            'totalFound', 'pendingFound', 'completedFound', 'cancelledFound'
        ));
    }

    public function counselors()
    {
        $counselors = User::where('role', 'counselor')->get()->map(function ($c) {
            $c->appointments_count = Appointment::where('counselor_user_id', $c->id)->count();
            return $c;
        });

        $currentAssignments = CounselorAssignment::whereNull('effective_to')
            ->latest('effective_from')->get()->keyBy('counselor_user_id');

        $history = CounselorAssignment::with(['counselor', 'changedBy'])
            ->orderByDesc('effective_from')->get()->groupBy('counselor_user_id');

        $departments = collect(['CCJEF', 'SAS', 'SBA', 'SEA', 'SED', 'SHS', 'SHTM', 'SNAMS', 'SOC', 'Unassigned']);

        return view('head.counselors', compact('counselors', 'currentAssignments', 'history', 'departments'));
    }

    public function assignCounselor(Request $request)
    {
        $data = $request->validate([
            'counselor_user_id' => 'required|exists:users,id',
            'department'        => 'required|string|max:120',
            'reason'            => 'nullable|string',
        ]);

        CounselorAssignment::where('counselor_user_id', $data['counselor_user_id'])
            ->whereNull('effective_to')->update(['effective_to' => now()]);

        CounselorAssignment::create([
            'counselor_user_id'  => $data['counselor_user_id'],
            'department'         => $data['department'],
            'effective_from'     => now(),
            'changed_by_user_id' => Auth::id(),
            'change_type'        => 'assigned',
            'reason'             => $data['reason'] ?? null,
        ]);

        User::where('id', $data['counselor_user_id'])->update(['department' => $data['department']]);

        AuditLog::create([
            'actor_user_id' => Auth::id(), 'event_type' => 'counselor_assigned',
            'model_type' => 'User', 'model_id' => $data['counselor_user_id'],
            'description' => "Assigned counselor to {$data['department']}",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Counselor assigned successfully.');
    }

    public function reassignCounselor(Request $request, User $user)
    {
        $data = $request->validate([
            'department' => 'required|string|max:120',
            'reason'     => 'nullable|string',
        ]);

        $previous = CounselorAssignment::where('counselor_user_id', $user->id)
            ->whereNull('effective_to')->first();

        if ($previous) { $previous->update(['effective_to' => now()]); }

        CounselorAssignment::create([
            'counselor_user_id'  => $user->id,
            'department'         => $data['department'],
            'effective_from'     => now(),
            'changed_by_user_id' => Auth::id(),
            'change_type'        => 'reassigned',
            'reason'             => $data['reason'] ?? null,
        ]);

        $oldDept = $previous->department ?? 'Unassigned';
        $user->update(['department' => $data['department']]);

        AuditLog::create([
            'actor_user_id' => Auth::id(), 'event_type' => 'counselor_reassigned',
            'model_type' => 'User', 'model_id' => $user->id,
            'description' => "Reassigned {$user->name}: {$oldDept} → {$data['department']}",
            'metadata' => ['old' => $oldDept, 'new' => $data['department']],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Counselor reassigned successfully.');
    }

    public function reports()
    {
        $statusCounts = Appointment::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');
        $workload = User::where('role', 'counselor')->get()->map(function ($c) {
            $c->total = Appointment::where('counselor_user_id', $c->id)->count();
            return $c;
        });
        $monthly = Appointment::selectRaw("DATE_FORMAT(scheduled_at, '%Y-%m') as month, COUNT(*) as c")
            ->where('scheduled_at', '>=', now()->subMonths(6))->groupBy('month')->orderBy('month')->pluck('c', 'month');
        $feedbackAvg = Feedback::avg('rating') ?? 0;

        return view('head.reports', compact('statusCounts', 'workload', 'monthly', 'feedbackAvg'));
    }

    public function auditLog(Request $request)
    {
        $query = AuditLog::with('actor')->orderByDesc('created_at');
        if ($request->filled('event_type')) { $query->where('event_type', $request->event_type); }
        if ($request->filled('actor_id')) { $query->where('actor_user_id', $request->actor_id); }
        $logs = $query->paginate(30)->withQueryString();
        $eventTypes = AuditLog::distinct()->pluck('event_type')->filter();
        $actors = User::whereIn('id', AuditLog::distinct()->pluck('actor_user_id')->filter())->get();
        return view('head.audit-log', compact('logs', 'eventTypes', 'actors'));
    }

    public function notifications(Request $request)
    {
        $query = Notification::with('recipient')->orderByDesc('created_at');
        if ($request->filled('channel')) { $query->where('channel', $request->channel); }
        if ($request->filled('status')) { $query->where('status', $request->status); }
        $notifications = $query->paginate(30)->withQueryString();
        return view('head.notifications', compact('notifications'));
    }

    public function createCounselor(Request $request)
    {
        // 1. Validate the inputs
        $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255', 'unique:users',
                'ends_with:@hau.edu.ph'
            ],
            'department' => 'required|string',
        ]);

        // 2. Format Name and Generate Password
        $fullName = $request->last_name . ', ' . $request->first_name;
        $generatedPassword = 'HAU@' . substr(str_shuffle('1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 5);

        // 3. Create the User (Counselor)
        $counselor = User::create([
            'name' => $fullName,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($generatedPassword),
            'role' => 'counselor',
            'department' => $request->department,
            'email_verified_at' => now(),
            'account_status' => 'Active',
            'needs_password_change' => true // Forces password change on first login
        ]);

        // 4. Create the initial assignment record (For Audit Trail)
        CounselorAssignment::create([
            'counselor_user_id'  => $counselor->id,
            'department'         => $request->department,
            'effective_from'     => now(),
            'changed_by_user_id' => Auth::id(),
            'change_type'        => 'initial_assignment',
            'reason'             => 'Account created by Head of Guidance',
        ]);

        // 5. Log the action to the Audit Log
        AuditLog::create([
            'actor_user_id' => Auth::id(), 
            'event_type'    => 'counselor_created',
            'model_type'    => 'User', 
            'model_id'      => $counselor->id,
            'description'   => "Created counselor {$fullName} for {$request->department}",
            'ip_address'    => $request->ip(),
        ]);

        // 6. Send success message back to the dashboard (includes the generated password)
        return back()->with('success', "Counselor account created! The generated password is: <strong>{$generatedPassword}</strong>");
    }
}