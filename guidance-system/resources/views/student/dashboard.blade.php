@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('theme-color', '#800000')
@section('page-title', 'Student Portal')
@section('role-title', 'Student')

@section('sidebar-links')
    <a href="/student" class="list-group-item {{ Request::is('student') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/appointments/create" class="list-group-item {{ Request::is('appointments/create') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
    <a href="/student/settings" class="list-group-item {{ Request::is('student/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-md-end mb-4 mt-2">
        <div>
            <h2 class="fw-bold mb-1">Welcome, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
            <p class="text-muted mb-0">Track your counseling sessions and appointments here.</p>
        </div>
        <a href="/appointments/create" class="btn btn-primary-custom fw-bold px-4 py-2 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Book New Appointment
        </a>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold" style="font-size: 0.85rem;">Pending</p><h2 class="mb-0 fw-bold">{{ $pendingCount }}</h2></div><div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold" style="font-size: 0.85rem;">Confirmed</p><h2 class="mb-0 fw-bold">{{ $confirmedCount }}</h2></div><div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold" style="font-size: 0.85rem;">Completed</p><h2 class="mb-0 fw-bold">{{ $completedCount }}</h2></div><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-check-all"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold" style="font-size: 0.85rem;">Cancelled</p><h2 class="mb-0 fw-bold">{{ $cancelledCount }}</h2></div><div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle"></i></div></div></div></div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-0" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#pending">Pending</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#confirmed">Upcoming Sessions</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#completed">History</button></li>
    </ul>

    <div class="tab-content bg-white shadow-sm rounded-bottom p-0" style="border: 1px solid #dee2e6; border-top: none;">
        
        <!-- PENDING TAB -->
        <div class="tab-pane fade show active" id="pending">
            <table class="table table-hover align-middle">
                <thead><tr><th class="ps-4">Counselor</th><th>Requested Date</th><th>Mode</th><th>Status</th><th class="text-end pe-4">Action</th></tr></thead>
                <tbody>
                    @forelse($pendingAppointments as $appt)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="student-avatar">{{ strtoupper(substr($appt->counselor->name ?? 'U', 0, 1)) }}</div>
                                    <div class="fw-semibold">{{ $appt->counselor->name ?? 'Unassigned' }}</div>
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                            <td>{{ $appt->consultation_type }}</td>
                            <td><span class="badge bg-warning text-dark rounded-pill px-3 py-1">Pending Approval</span></td>
                            <td class="text-end pe-4">
                                <form method="POST" action="/student/appointments/cancel/{{ $appt->id }}" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger fw-bold">Cancel Request</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i> You have no pending requests.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- CONFIRMED TAB -->
        <div class="tab-pane fade" id="confirmed">
            <table class="table table-hover align-middle">
                <thead><tr><th class="ps-4">Counselor</th><th>Confirmed Date</th><th>Mode</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($confirmedAppointments as $appt)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="student-avatar">{{ strtoupper(substr($appt->counselor->name ?? 'U', 0, 1)) }}</div>
                                    <div class="fw-semibold">{{ $appt->counselor->name ?? 'Unassigned' }}</div>
                                </div>
                            </td>
                            <td class="fw-semibold text-success">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                            <td>
                                @if($appt->consultation_type == 'Online')
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3 py-1"><i class="bi bi-camera-video me-1"></i> Online</span>
                                    @if($appt->teams_meeting_url)
                                        <br><a href="{{ $appt->teams_meeting_url }}" target="_blank" class="small text-primary mt-1 d-inline-block"><i class="bi bi-link-45deg"></i> Join Teams Meeting</a>
                                    @endif
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3 py-1"><i class="bi bi-building me-1"></i> F2F</span>
                                @endif
                            </td>
                            <td><span class="badge bg-success rounded-pill px-3 py-1">Confirmed</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2"></i> No upcoming confirmed sessions.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- COMPLETED TAB -->
        <div class="tab-pane fade" id="completed">
            <table class="table table-hover align-middle">
                <thead><tr><th class="ps-4">Counselor</th><th>Date</th><th>Mode</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($completedAppointments as $appt)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="student-avatar">{{ strtoupper(substr($appt->counselor->name ?? 'U', 0, 1)) }}</div>
                                    <div class="fw-semibold">{{ $appt->counselor->name ?? 'Unassigned' }}</div>
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                            <td>{{ $appt->consultation_type }}</td>
                            <td><span class="badge bg-primary rounded-pill px-3 py-1">Completed</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-clipboard-check fs-2 d-block mb-2"></i> No completed sessions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection