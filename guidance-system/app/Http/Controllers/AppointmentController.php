<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AppointmentController extends Controller
{
    // Show the booking form
    public function create() {
        $counselors = User::where('role', 'counselor')->get();
        return view('student.book', compact('counselors'));
    }

    // Save the booking to the database
    public function store(Request $request) {
        // Validate the form data
        $request->validate([
            'counselor_user_id' => 'required|exists:users,id',
            'consultation_type' => 'required|in:Face-to-face,Online',
            'scheduled_at' => 'required|date|after:now',
            'concern_type' => 'required|string', // <-- NEWLY ADDED
            'reason_for_consultation' => 'required|string|max:1000',
        ]);

        // Create the appointment
        Appointment::create([
            'student_user_id' => Auth::id(),
            'counselor_user_id' => $request->counselor_user_id,
            'consultation_type' => $request->consultation_type,
            'scheduled_at' => $request->scheduled_at,
            'status' => 'Pending',
            'concern_type' => $request->concern_type, // <-- NEWLY ADDED
            'reason_for_consultation' => $request->reason_for_consultation,
            'is_urgent' => $request->has('is_urgent') ? true : false,
        ]);

        // Redirect back to dashboard with a success message
        return redirect('/student')->with('success', 'Appointment requested successfully! Waiting for counselor approval.');
    }

    // Show the student's dashboard with their appointments
    public function studentDashboard() {
        $studentId = Auth::id();

        // 1. Fetch Stats
        $pendingCount = Appointment::where('student_user_id', $studentId)->where('status', 'Pending')->count();
        $confirmedCount = Appointment::where('student_user_id', $studentId)->where('status', 'Confirmed')->count();
        $completedCount = Appointment::where('student_user_id', $studentId)->where('status', 'Completed')->count();
        $cancelledCount = Appointment::where('student_user_id', $studentId)->where('status', 'Cancelled')->count();

        // 2. Fetch Lists for Tabs
        $pendingAppointments = Appointment::where('student_user_id', $studentId)->where('status', 'Pending')->orderBy('scheduled_at', 'asc')->get();
        $confirmedAppointments = Appointment::where('student_user_id', $studentId)->where('status', 'Confirmed')->orderBy('scheduled_at', 'asc')->get();
        $completedAppointments = Appointment::where('student_user_id', $studentId)->where('status', 'Completed')->orderBy('scheduled_at', 'desc')->get();
        $cancelledAppointments = Appointment::where('student_user_id', $studentId)->where('status', 'Cancelled')->orderBy('scheduled_at', 'desc')->get();

        return view('student.dashboard', compact(
            'pendingAppointments', 'confirmedAppointments', 'completedAppointments', 'cancelledAppointments',
            'pendingCount', 'confirmedCount', 'completedCount', 'cancelledCount'
        ));
    }
}