<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use App\Models\CaseRecord;
use App\Models\FollowUp;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CounselorController extends Controller
{
    public function index(Request $request) {
        $counselorId = Auth::id();
        $filter = $request->input('filter', 'all');
        $year = $request->input('year');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $baseQuery = Appointment::where('counselor_user_id', $counselorId);
        $dateLabel = "All Time";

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

        $pendingCount = (clone $baseQuery)->where('status', 'Pending')->count();
        $confirmedCount = (clone $baseQuery)->where('status', 'Confirmed')->count();
        $completedCount = (clone $baseQuery)->where('status', 'Completed')->count();
        $cancelledCount = (clone $baseQuery)->where('status', 'Cancelled')->count();

        $totalFiltered = (clone $baseQuery)->count();
        $uniqueStudents = (clone $baseQuery)->distinct('student_user_id')->count('student_user_id');
        $completionRate = $totalFiltered > 0 ? round(($completedCount / $totalFiltered) * 100) : 0;

        $todayAbsoluteCount = Appointment::where('counselor_user_id', $counselorId)
                                ->whereDate('scheduled_at', \Carbon\Carbon::today())
                                ->where('status', 'Confirmed')
                                ->count();

        $pendingAppointments = (clone $baseQuery)->where('status', 'Pending')->orderBy('scheduled_at', 'asc')->get();
        $confirmedAppointments = (clone $baseQuery)->where('status', 'Confirmed')->orderBy('scheduled_at', 'asc')->get();
        $completedAppointments = (clone $baseQuery)->where('status', 'Completed')->orderBy('scheduled_at', 'desc')->get();
        $cancelledAppointments = (clone $baseQuery)->where('status', 'Cancelled')->orderBy('scheduled_at', 'desc')->get();

        return view('counselor.dashboard', compact(
            'pendingAppointments', 'confirmedAppointments', 'completedAppointments', 'cancelledAppointments',
            'pendingCount', 'confirmedCount', 'completedCount', 'cancelledCount',
            'filter', 'year', 'startDate', 'endDate', 'dateLabel',
            'totalFiltered', 'uniqueStudents', 'completionRate', 'todayAbsoluteCount'
        ));
    }

    public function caseNotes() {
        $caseNotes = CaseRecord::with(['student', 'appointment'])
                        ->where('counselor_user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('counselor.case-notes', compact('caseNotes'));
    }

    public function settings() {
        return view('counselor.settings');
    }

    public function updateProfile(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'The provided password does not match your current password.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password changed successfully!');
    }

    public function studentProfile($id) {
        $student = User::findOrFail($id);
        $hasAccess = Appointment::where('counselor_user_id', Auth::id())->where('student_user_id', $id)->exists();
        if (!$hasAccess) abort(403);

        $appointments = Appointment::with('caseRecord')->where('student_user_id', $id)->where('counselor_user_id', Auth::id())->orderBy('scheduled_at', 'desc')->get();
        $completedCount = $appointments->where('status', 'Completed')->count();
        $cancelledCount = $appointments->where('status', 'Cancelled')->count();

        return view('counselor.student-profile', compact('student', 'appointments', 'completedCount', 'cancelledCount'));
    }

    public function approve(Request $request, $id) {
        $appointment = Appointment::findOrFail($id);
        if ($appointment->counselor_user_id !== Auth::id()) abort(403);

        if ($appointment->consultation_type === 'Online') {
            $request->validate(['teams_meeting_url' => 'required|url']);
            $appointment->teams_meeting_url = $request->teams_meeting_url;
        }

        $appointment->status = 'Confirmed';
        $appointment->save();
        return back()->with('success', 'Appointment confirmed successfully!');
    }

    public function cancel($id) {
        $appointment = Appointment::findOrFail($id);
        if ($appointment->counselor_user_id !== Auth::id() && $appointment->student_user_id !== Auth::id()) abort(403);
        $appointment->status = 'Cancelled';
        $appointment->save();
        return back()->with('success', 'Appointment marked as Cancelled.');
    }

    public function reschedule(Request $request, $id) {
        $appointment = Appointment::findOrFail($id);
        if ($appointment->counselor_user_id !== Auth::id()) abort(403);
        $request->validate(['new_scheduled_at' => 'required|date|after:now']);
        $appointment->scheduled_at = $request->new_scheduled_at;
        $appointment->save();
        return back()->with('success', 'Appointment rescheduled successfully.');
    }

    public function complete(Request $request, $id) {
        $request->validate(['session_notes' => 'required|string|min:10']);
        $appointment = Appointment::findOrFail($id);
        if ($appointment->counselor_user_id !== Auth::id()) abort(403);

        $appointment->status = 'Completed';
        $appointment->save();

        CaseRecord::create([
            'appointment_id' => $appointment->id,
            'student_user_id' => $appointment->student_user_id,
            'counselor_user_id' => Auth::id(),
            'session_notes' => $request->session_notes,
            'case_status' => 'Closed'
        ]);

        return back()->with('success', 'Session completed and case notes saved securely.');
    }

    /**
     * Schedule a follow-up.
     * Creates BOTH a new Appointment (for the actual future session)
     * AND a FollowUp tracking record (so it appears on /counselor/follow-ups).
     */
    public function followUp(Request $request, $id) {
        $original = Appointment::findOrFail($id);
        if ($original->counselor_user_id !== Auth::id()) abort(403);

        $request->validate([
            'followup_date' => 'required|date|after:now',
            'followup_reason' => 'required|string',
        ]);

        // 1. Tracking record linked to the original case
        if ($original->caseRecord) {
            FollowUp::create([
                'case_record_id' => $original->caseRecord->id,
                'student_user_id' => $original->student_user_id,
                'counselor_user_id' => Auth::id(),
                'scheduled_at' => $request->followup_date,
                'reason' => $request->followup_reason,
                'status' => 'Scheduled',
            ]);
        }

        // 2. New appointment for the actual future session
        Appointment::create([
            'student_user_id' => $original->student_user_id,
            'counselor_user_id' => Auth::id(),
            'consultation_type' => $original->consultation_type,
            'scheduled_at' => $request->followup_date,
            'status' => 'Pending',
            'reason_for_consultation' => 'Follow-up for session on ' . \Carbon\Carbon::parse($original->scheduled_at)->format('M d, Y') . '. Reason: ' . $request->followup_reason,
        ]);

        return back()->with('success', 'Follow-up scheduled and tracking record created.');
    }

    /**
     * Case Summary — generated as a PDF (FR-11).
     */
    public function caseSummary($id) {
        $appointment = Appointment::with(['student', 'counselor', 'caseRecord'])->findOrFail($id);
        if ($appointment->counselor_user_id !== Auth::id()) abort(403);
        if (!$appointment->caseRecord) abort(404, 'No case notes found for this appointment.');

        // Log the generation event (FR-19)
        AuditLog::create([
            'actor_user_id' => Auth::id(),
            'event_type' => 'case_summary_generated',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'description' => "Generated Case Summary for {$appointment->student->name}",
            'ip_address' => request()->ip(),
        ]);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('counselor.case-summary-pdf', [
            'appointment' => $appointment,
        ])->setPaper('a4', 'portrait');

        $filename = 'CaseSummary_' . str_replace(' ', '_', $appointment->student->name)
                  . '_' . $appointment->scheduled_at->format('Ymd') . '.pdf';

        return $pdf->stream($filename);
    }

    // ========================================================
    // FOLLOW-UP MANAGEMENT (FR-16)
    // ========================================================

    public function followUps() {
        $counselorId = Auth::id();

        $followUps = FollowUp::with(['caseRecord', 'student'])
            ->where('counselor_user_id', $counselorId)
            ->orderByRaw("CASE WHEN status = 'Scheduled' THEN 0 ELSE 1 END")
            ->orderBy('scheduled_at')
            ->get();

        return view('counselor.follow-ups', [
            'followUps' => $followUps,
            'scheduledCount' => $followUps->where('status', 'Scheduled')->count(),
            'completedCount' => $followUps->where('status', 'Completed')->count(),
            'missedCount'    => $followUps->where('status', 'Missed')->count(),
        ]);
    }

    public function completeFollowUp(Request $request, $id) {
        $followUp = FollowUp::where('counselor_user_id', Auth::id())->findOrFail($id);
        $request->validate(['notes' => 'nullable|string']);

        $followUp->update([
            'status' => 'Completed',
            'completed_at' => now(),
            'notes' => $request->notes,
        ]);

        AuditLog::create([
            'actor_user_id' => Auth::id(),
            'event_type' => 'followup_completed',
            'model_type' => 'FollowUp',
            'model_id' => $followUp->id,
            'description' => "Marked follow-up #{$followUp->id} as completed",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Follow-up marked as completed.');
    }

    public function missFollowUp(Request $request, $id) {
        $followUp = FollowUp::where('counselor_user_id', Auth::id())->findOrFail($id);
        $followUp->update(['status' => 'Missed']);
        return back()->with('success', 'Follow-up marked as missed.');
    }

    public function cancelFollowUp(Request $request, $id) {
        $followUp = FollowUp::where('counselor_user_id', Auth::id())->findOrFail($id);
        $followUp->update(['status' => 'Cancelled']);
        return back()->with('success', 'Follow-up cancelled.');
    }
}