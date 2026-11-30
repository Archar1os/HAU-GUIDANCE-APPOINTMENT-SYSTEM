@extends('layouts.app')

@section('title', 'Counselor Dashboard')
@section('theme-color', '#800000')
@section('page-title', 'Counselor Portal')
@section('role-title', 'Department Counselor')

@section('sidebar-links')
    <a href="/counselor" class="list-group-item {{ Request::is('counselor') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/counselor/case-notes" class="list-group-item {{ Request::is('counselor/case-notes') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Case Notes</a>
    <a href="/counselor/follow-ups" class="list-group-item {{ Request::is('counselor/follow-ups') ? 'active' : '' }}"><i class="bi bi-arrow-repeat"></i> Follow-ups</a>
    <a href="/counselor/settings" class="list-group-item {{ Request::is('counselor/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="mb-4 mt-2 d-flex justify-content-between align-items-end flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Overview</h2>
            <p class="text-muted mb-0">Manage your appointments and student sessions.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span class="small fw-semibold">Showing: {{ $dateLabel }}</span>
        </div>
    </div>

    {{-- Ultimate Filter Bar --}}
    <div class="card border-0 shadow-sm mb-4 bg-white p-3" style="border-left: 4px solid var(--theme-color) !important;">
        <form method="GET" action="/counselor" class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="btn-group w-100" role="group">
                    <a href="/counselor?filter=today" class="btn btn-outline-secondary btn-sm {{ $filter == 'today' ? 'active' : '' }}" style="{{ $filter == 'today' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Today</a>
                    <a href="/counselor?filter=week" class="btn btn-outline-secondary btn-sm {{ $filter == 'week' ? 'active' : '' }}" style="{{ $filter == 'week' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Week</a>
                    <a href="/counselor?filter=month" class="btn btn-outline-secondary btn-sm {{ $filter == 'month' ? 'active' : '' }}" style="{{ $filter == 'month' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Month</a>
                    <a href="/counselor?filter=all" class="btn btn-outline-secondary btn-sm {{ $filter == 'all' ? 'active' : '' }}" style="{{ $filter == 'all' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">All</a>
                </div>
            </div>
            <div class="col-md-2">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Year</option>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <div class="input-group input-group-sm">
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" required>
                    <span class="input-group-text bg-light text-muted">to</span>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" required>
                </div>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white w-100 fw-bold" style="background-color: #800000;">Apply</button>
                <a href="/counselor" class="btn btn-sm btn-light border fw-bold" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>

    <!-- Main Stats Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Pending</p><h3 class="mb-0 fw-bold">{{ $pendingCount }}</h3></div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Confirmed</p><h3 class="mb-0 fw-bold text-success">{{ $confirmedCount }}</h3></div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Completed</p><h3 class="mb-0 fw-bold text-primary">{{ $completedCount }}</h3></div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-check-all"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Cancelled</p><h3 class="mb-0 fw-bold text-danger">{{ $cancelledCount }}</h3></div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytical Insights Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card border-0 shadow-sm p-3 bg-light bg-opacity-50"><p class="text-muted small fw-bold text-uppercase mb-1"><i class="bi bi-people-fill me-1"></i> Unique Students</p><h4 class="fw-bold mb-0 text-dark">{{ $uniqueStudents }}</h4></div></div>
        <div class="col-md-3"><div class="card border-0 shadow-sm p-3 bg-light bg-opacity-50"><p class="text-muted small fw-bold text-uppercase mb-1"><i class="bi bi-calendar-day-fill me-1"></i> Today's Schedule</p><h4 class="fw-bold mb-0 text-dark">{{ $todayAbsoluteCount }}</h4></div></div>
        <div class="col-md-3"><div class="card border-0 shadow-sm p-3 bg-light bg-opacity-50"><p class="text-muted small fw-bold text-uppercase mb-1"><i class="bi bi-graph-up me-1"></i> Completion Rate</p><h4 class="fw-bold mb-0 text-dark">{{ $completionRate }}%</h4></div></div>
        <div class="col-md-3"><div class="card border-0 shadow-sm p-3 bg-light bg-opacity-50"><p class="text-muted small fw-bold text-uppercase mb-1"><i class="bi bi-collection-fill me-1"></i> Total Sessions</p><h4 class="fw-bold mb-0 text-dark">{{ $totalFiltered }}</h4></div></div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-0" id="appointmentTabs" role="tablist">
        <li class="nav-item"><button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#pending">Pending Requests</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#confirmed">My Schedule</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#completed">Completed</button></li>
        <li class="nav-item"><button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#cancelled">Cancelled</button></li>
    </ul>

    <div class="tab-content bg-white shadow-sm rounded-bottom p-0" style="border: 1px solid #dee2e6; border-top: none;">
        
        <!-- PENDING TAB -->
        <div class="tab-pane fade show active" id="pending">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Student</th><th>Requested Date</th><th>Mode</th><th>Reason</th><th class="text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($pendingAppointments as $appt)
                            <tr>
                                <td class="ps-4">
                                    <a href="/counselor/student/{{ $appt->student->id }}" class="student-link">
                                        <div class="student-avatar">{{ strtoupper(substr($appt->student->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-semibold">{{ $appt->student->name }}</div>
                                            @if($appt->is_urgent) <span class="badge bg-danger text-white mt-1" style="font-size: 0.65rem;"><i class="bi bi-exclamation-triangle-fill"></i> URGENT</span> @endif
                                        </div>
                                    </a>
                                </td>
                                <td class="small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>
                                    @if($appt->consultation_type == 'Online') <span class="badge bg-info bg-opacity-10 text-info border border-info rounded-pill px-3 py-1"><i class="bi bi-camera-video me-1"></i> Online</span>
                                    @else <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3 py-1"><i class="bi bi-building me-1"></i> F2F</span> @endif
                                </td>
                                <td class="text-muted small text-truncate" style="max-width: 200px;">{{ $appt->reason_for_consultation }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="/counselor/student/{{ $appt->student->id }}" class="btn btn-outline-info btn-sm fw-bold" title="View Profile"><i class="bi bi-person-lines-fill"></i></a>
                                        @if($appt->consultation_type == 'Online')
                                            <button class="btn btn-success btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#approveOnlineModal{{ $appt->id }}"><i class="bi bi-check-lg"></i> Approve</button>
                                        @else
                                            <form method="POST" action="/counselor/approve/{{ $appt->id }}">@csrf <button class="btn btn-success btn-sm fw-bold"><i class="bi bi-check-lg"></i> Approve</button></form>
                                        @endif
                                        <button class="btn btn-warning text-dark btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#rescheduleModal{{ $appt->id }}" title="Reschedule"><i class="bi bi-calendar-event"></i></button>
                                        <form method="POST" action="/counselor/cancel/{{ $appt->id }}" onsubmit="return confirm('Decline this request?');">@csrf <button class="btn btn-outline-danger btn-sm fw-bold" title="Decline"><i class="bi bi-x-lg"></i></button></form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i> No pending requests.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CONFIRMED TAB -->
        <div class="tab-pane fade" id="confirmed">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Student</th><th>Confirmed Date</th><th>Mode</th><th class="text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($confirmedAppointments as $appt)
                            <tr>
                                <td class="ps-4">
                                    <a href="/counselor/student/{{ $appt->student->id }}" class="student-link">
                                        <div class="student-avatar">{{ strtoupper(substr($appt->student->name, 0, 1)) }}</div>
                                        <div>
                                            <div class="fw-semibold">{{ $appt->student->name }}</div>
                                            @if($appt->is_urgent) <span class="badge bg-danger text-white mt-1" style="font-size: 0.65rem;"><i class="bi bi-exclamation-triangle-fill"></i> URGENT</span> @endif
                                        </div>
                                    </a>
                                </td>
                                <td class="fw-semibold text-success small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="/counselor/student/{{ $appt->student->id }}" class="btn btn-outline-info btn-sm fw-bold" title="View Profile"><i class="bi bi-person-lines-fill"></i></a>
                                        <button class="btn btn-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#completeModal{{ $appt->id }}"><i class="bi bi-check-all"></i> Complete</button>
                                        <button class="btn btn-warning text-dark btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#emergencyModal{{ $appt->id }}" title="Emergency Reschedule"><i class="bi bi-exclamation-triangle"></i></button>
                                        <form method="POST" action="/counselor/cancel/{{ $appt->id }}" onsubmit="return confirm('Cancel this session?');">@csrf <button class="btn btn-outline-danger btn-sm fw-bold" title="Cancel"><i class="bi bi-x-circle"></i></button></form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-calendar-x fs-2 d-block mb-2"></i> No confirmed appointments.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- COMPLETED TAB -->
        <div class="tab-pane fade" id="completed">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Student</th><th>Date Completed</th><th>Mode</th><th class="text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($completedAppointments as $appt)
                            <tr>
                                <td class="ps-4">
                                    <a href="/counselor/student/{{ $appt->student->id }}" class="student-link">
                                        <div class="student-avatar">{{ strtoupper(substr($appt->student->name, 0, 1)) }}</div>
                                        <div class="fw-semibold">{{ $appt->student->name }}</div>
                                    </a>
                                </td>
                                <td class="small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button class="btn btn-outline-dark btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#viewNotesModal{{ $appt->id }}"><i class="bi bi-file-text"></i> Notes</button>
                                        <a href="/counselor/appointments/summary/{{ $appt->id }}" target="_blank" class="btn btn-outline-secondary btn-sm fw-bold" title="Generate PDF"><i class="bi bi-printer"></i> Summary</a>
                                        <a href="/counselor/student/{{ $appt->student->id }}" class="btn btn-outline-info btn-sm fw-bold" title="View Profile"><i class="bi bi-person-lines-fill"></i></a>
                                        <button class="btn btn-outline-primary btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#followupModal{{ $appt->id }}"><i class="bi bi-arrow-repeat"></i> Follow-up</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-clipboard-check fs-2 d-block mb-2"></i> No completed sessions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- CANCELLED TAB -->
        <div class="tab-pane fade" id="cancelled">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th class="ps-4">Student</th><th>Original Date</th><th>Mode</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($cancelledAppointments as $appt)
                            <tr class="opacity-75">
                                <td class="ps-4">
                                    <a href="/counselor/student/{{ $appt->student->id }}" class="student-link">
                                        <div class="student-avatar bg-danger bg-opacity-25 text-danger">{{ strtoupper(substr($appt->student->name, 0, 1)) }}</div>
                                        <div class="fw-semibold text-muted text-decoration-line-through">{{ $appt->student->name }}</div>
                                    </a>
                                </td>
                                <td class="small">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</td>
                                <td>{{ $appt->consultation_type }}</td>
                                <td><span class="badge bg-danger rounded-pill px-3 py-1">Cancelled</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-x-octagon fs-2 d-block mb-2"></i> No cancelled appointments.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODALS --}}
    @php
        $allAppts = $pendingAppointments->merge($confirmedAppointments)->merge($completedAppointments);
    @endphp
    @foreach($allAppts as $appt)
        
        {{-- Approve Online Modal --}}
        <div class="modal fade" id="approveOnlineModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="/counselor/approve/{{ $appt->id }}">
                        @csrf
                        <div class="modal-header bg-success bg-opacity-10 border-0">
                            <h5 class="modal-title fw-bold text-success"><i class="bi bi-camera-video me-2"></i>Approve Online Session</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3 small">Student: <strong class="text-dark">{{ $appt->student->name }}</strong></p>
                            <label class="form-label fw-bold">MS Teams Meeting Link <span class="text-danger">*</span></label>
                            <input type="url" name="teams_meeting_url" class="form-control" placeholder="https://teams.microsoft.com/..." required>
                            <div class="form-text small">This link will be emailed to the student.</div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success fw-bold">Confirm & Send Link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Reschedule Modal (Pending) --}}
        <div class="modal fade" id="rescheduleModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="/counselor/reschedule/{{ $appt->id }}">
                        @csrf
                        <div class="modal-header bg-warning bg-opacity-10 border-0">
                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-calendar-event me-2"></i>Reschedule Request</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3 small">Student: <strong class="text-dark">{{ $appt->student->name }}</strong></p>
                            <label class="form-label fw-bold">New Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="new_scheduled_at" class="form-control" required>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning text-dark fw-bold">Save New Time</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Emergency Reschedule Modal (Confirmed) --}}
        <div class="modal fade" id="emergencyModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="/counselor/reschedule/{{ $appt->id }}">
                        @csrf
                        <div class="modal-header bg-warning bg-opacity-10 border-0">
                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-exclamation-triangle text-warning me-2"></i>Emergency Reschedule</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3 small">Current schedule: <strong>{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y - h:i A') }}</strong></p>
                            <label class="form-label fw-bold">New Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="new_scheduled_at" class="form-control" required>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-warning text-dark fw-bold">Reschedule Session</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Complete Session Modal --}}
        <div class="modal fade" id="completeModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="/counselor/complete/{{ $appt->id }}">
                        @csrf
                        <div class="modal-header bg-primary bg-opacity-10 border-0">
                            <h5 class="modal-title fw-bold text-primary"><i class="bi bi-journal-check me-2"></i>Complete Session</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3 small">Student: <strong class="text-dark">{{ $appt->student->name }}</strong></p>
                            <label class="form-label fw-bold">Session Notes <span class="text-danger">*</span></label>
                            <textarea name="session_notes" class="form-control" rows="5" required placeholder="Document the student's concerns, interventions used, and plan..."></textarea>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary fw-bold">Save Notes & Close Session</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- View Notes Modal --}}
        <div class="modal fade" id="viewNotesModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-journal-text me-2"></i>Case Notes: {{ $appt->student->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3 small">
                            <strong>Session Date:</strong> {{ \Carbon\Carbon::parse($appt->scheduled_at)->format('F d, Y - h:i A') }}<br>
                            <strong>Reason:</strong> {{ $appt->reason_for_consultation }}
                        </div>
                        <hr>
                        @if($appt->caseRecord)
                            <label class="form-label fw-bold text-muted small text-uppercase">Counselor Session Notes:</label>
                            <div class="notes-box">{{ $appt->caseRecord->session_notes }}</div>
                        @else
                            <div class="alert alert-warning border-0"><i class="bi bi-exclamation-triangle"></i> No case notes recorded yet.</div>
                        @endif
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Follow-up Modal --}}
        <div class="modal fade" id="followupModal{{ $appt->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="/counselor/followup/{{ $appt->id }}">
                        @csrf
                        <div class="modal-header bg-primary bg-opacity-10 border-0">
                            <h5 class="modal-title fw-bold text-primary"><i class="bi bi-arrow-repeat me-2"></i>Schedule Follow-up</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3 small">Student: <strong class="text-dark">{{ $appt->student->name }}</strong></p>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Follow-up Date & Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="followup_date" class="form-control" required>
                            </div>
                            <div>
                                <label class="form-label fw-bold">Reason for Follow-up <span class="text-danger">*</span></label>
                                <textarea name="followup_reason" class="form-control" rows="2" required placeholder="e.g., Check-in on student's progress..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary fw-bold">Create Follow-up</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    @endforeach
@endsection