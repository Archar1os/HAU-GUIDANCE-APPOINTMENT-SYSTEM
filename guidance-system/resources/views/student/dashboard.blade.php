@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('theme-color', '#800000') <!-- HAU Maroon -->
@section('page-title', 'Student Portal')
@section('role-title', 'Student')

@section('sidebar-links')
    <a href="/student" class="list-group-item {{ Request::is('student') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/appointments/create" class="list-group-item {{ Request::is('appointments/create') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
    <a href="/student/settings" class="list-group-item {{ Request::is('student/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-md-end mb-4 mt-2 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="font-size: 2.2rem;">Welcome, {{ explode(' ', Auth::user()->name)[0] }}! 🕊️</h2>
            <p class="text-muted mb-0" style="font-size: 1.1rem;">This is your safe space. How can we support you today?</p>
        </div>
        <a href="/appointments/create" class="btn text-white fw-bold px-4 py-3 shadow-sm" style="background-color: var(--theme-color); border-radius: 12px; font-size: 1.1rem;">
            <i class="bi bi-plus-circle-fill me-2"></i> Book New Appointment
        </a>
    </div>

    <!-- Privacy Banner -->
    <div class="alert border-0 d-flex align-items-center gap-3 mb-4" style="background-color: rgba(128, 0, 0, 0.08); border-radius: 15px; padding: 1.2rem;">
        <i class="bi bi-shield-lock-fill fs-3" style="color: var(--theme-color);"></i>
        <div>
            <h6 class="fw-bold mb-1" style="color: var(--theme-color);">100% Confidential</h6>
            <p class="mb-0 text-muted small">Your appointments and conversations are strictly protected under the Data Privacy Act (RA 10173). Only you and your assigned counselor can see these details.</p>
        </div>
    </div>

    <!-- Main Stats Row -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Pending</p><h3 class="mb-0 fw-bold text-warning">{{ $pendingCount }}</h3></div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Confirmed</p><h3 class="mb-0 fw-bold text-success">{{ $confirmedCount }}</h3></div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Completed</p><h3 class="mb-0 fw-bold text-primary">{{ $completedCount }}</h3></div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-check-all"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Cancelled</p><h3 class="mb-0 fw-bold text-danger">{{ $cancelledCount }}</h3></div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-0 flex-nowrap overflow-auto" role="tablist" style="white-space: nowrap;">
        <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#pending">Pending Requests</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#confirmed">Upcoming Sessions</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#completed">My History</button></li>
    </ul>

    <div class="tab-content bg-white shadow-sm rounded-bottom p-0" style="border: 1px solid #dee2e6; border-top: none;">
        
        <!-- PENDING TAB -->
        <div class="tab-pane fade show active" id="pending">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                <td class="small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td><span class="badge badge-soft-warning">Awaiting Approval</span></td>
                                <td class="text-end pe-4">
                                    <form method="POST" action="/student/appointments/cancel/{{ $appt->id }}" onsubmit="return confirm('Are you sure you want to cancel this request?');">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-danger fw-bold" style="border-radius: 8px;">Cancel Request</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i> You have no pending requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CONFIRMED TAB -->
        <div class="tab-pane fade" id="confirmed">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Counselor</th><th>Confirmed Date</th><th>Mode</th><th>Meeting Link / Room</th></tr></thead>
                    <tbody>
                        @forelse($confirmedAppointments as $appt)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="student-avatar">{{ strtoupper(substr($appt->counselor->name ?? 'U', 0, 1)) }}</div>
                                        <div class="fw-semibold">{{ $appt->counselor->name ?? 'Unassigned' }}</div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-success small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td>
                                    @if($appt->consultation_type == 'Online')
                                        @if($appt->teams_meeting_url)
                                            <a href="{{ $appt->teams_meeting_url }}" target="_blank" class="btn btn-sm text-white fw-bold" style="background-color: var(--theme-color); border-radius: 8px;"><i class="bi bi-camera-video me-1"></i> Join Teams Meeting</a>
                                        @else
                                            <span class="text-muted small fst-italic">Link will be provided soon</span>
                                        @endif
                                    @else
                                        <span class="badge badge-soft-primary"><i class="bi bi-building me-1"></i> Guidance Office</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2 opacity-50"></i> You have no upcoming sessions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- COMPLETED TAB -->
        <div class="tab-pane fade" id="completed">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Counselor</th><th>Date Completed</th><th>Mode</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($completedAppointments as $appt)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="student-avatar">{{ strtoupper(substr($appt->counselor->name ?? 'U', 0, 1)) }}</div>
                                        <div class="fw-semibold">{{ $appt->counselor->name ?? 'Unassigned' }}</div>
                                    </div>
                                </td>
                                <td class="small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td><span class="badge badge-soft-success">Completed</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-clipboard-check fs-2 d-block mb-2 opacity-50"></i> You haven't completed any sessions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection