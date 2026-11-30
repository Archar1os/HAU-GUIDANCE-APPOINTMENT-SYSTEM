@extends('layouts.app')

@section('title', 'Head of Guidance Dashboard')
@section('theme-color', '#800000')
@section('page-title', 'Executive Overview')
@section('role-title', 'Head of Guidance')

@section('sidebar-links')
    <a href="/head" class="list-group-item {{ Request::is('head') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Overview</a>
    <a href="/head/counselors" class="list-group-item {{ Request::is('head/counselors') ? 'active' : '' }}"><i class="bi bi-person-gear"></i> Counselor Assignments</a>
    <a href="/head/appointments" class="list-group-item {{ Request::is('head/appointments') ? 'active' : '' }}"><i class="bi bi-calendar3"></i> All Appointments</a>
    <a href="/head/reports" class="list-group-item {{ Request::is('head/reports') ? 'active' : '' }}"><i class="bi bi-graph-up"></i> Reports & Analytics</a>
    <a href="/head/audit-log" class="list-group-item {{ Request::is('head/audit-log') ? 'active' : '' }}"><i class="bi bi-shield-check"></i> Audit Log</a>
    <a href="/head/notifications" class="list-group-item {{ Request::is('head/notifications') ? 'active' : '' }}"><i class="bi bi-bell"></i> Notification Log</a>
    <a href="/head/settings" class="list-group-item {{ Request::is('head/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4 mt-2 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">University Overview</h2>
            <p class="text-muted mb-0">Monitor the entire Guidance and Counseling Office operations.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span class="small fw-semibold">Showing: {{ $dateLabel }}</span>
        </div>
    </div>

    {{-- Ultimate Filter Bar --}}
    <div class="card border-0 shadow-sm mb-4 bg-white p-3" style="border-left: 4px solid var(--theme-color) !important;">
        <form method="GET" action="/head" class="row g-2 align-items-end">
            <div class="col-md-4">
                <div class="btn-group w-100" role="group">
                    <a href="/head?filter=today" class="btn btn-outline-secondary btn-sm {{ $filter == 'today' ? 'active' : '' }}" style="{{ $filter == 'today' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Today</a>
                    <a href="/head?filter=week" class="btn btn-outline-secondary btn-sm {{ $filter == 'week' ? 'active' : '' }}" style="{{ $filter == 'week' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Week</a>
                    <a href="/head?filter=month" class="btn btn-outline-secondary btn-sm {{ $filter == 'month' ? 'active' : '' }}" style="{{ $filter == 'month' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Month</a>
                    <a href="/head?filter=all" class="btn btn-outline-secondary btn-sm {{ $filter == 'all' ? 'active' : '' }}" style="{{ $filter == 'all' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">All</a>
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
                <a href="/head" class="btn btn-sm btn-light border fw-bold" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>

    {{-- Filtered Stats Row --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Appointments</p>
                        <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">in selected period</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar2-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Pending Requests</p>
                        <h2 class="mb-0 fw-bold">{{ $pendingAppointments }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">awaiting action</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Urgent Cases</p>
                        <h2 class="mb-0 fw-bold">{{ $urgentCases }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">requires immediate care</small>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Active Counselors</p>
                        <h2 class="mb-0 fw-bold">{{ $totalCounselors }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">system-wide</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Counselor Assignments (Filtered counts) --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-person-gear me-2 text-muted"></i>Counselor Workload ({{ $dateLabel }})</h5>
                    <a href="/head/counselors" class="btn btn-sm btn-outline-primary fw-bold">Manage</a>
                </div>
                <div class="card-body p-0 mt-3">
                    <table class="table table-hover align-middle">
                        <thead><tr><th class="ps-4">Counselor</th><th>Department</th><th>Cases in Period</th></tr></thead>
                        <tbody>
                            @forelse($counselors as $counselor)
                                @php $assignment = $currentAssignments[$counselor->id] ?? null; @endphp
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="student-avatar">{{ strtoupper(substr($counselor->name, 0, 1)) }}</div>
                                            <div>
                                                <div class="fw-semibold">{{ $counselor->name }}</div>
                                                <div class="small text-muted">{{ $counselor->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($assignment)
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success">{{ $assignment->department }}</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Unassigned</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary rounded-pill px-3">{{ $counselor->appointments_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No counselors registered.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Appointments (Filtered) --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-muted"></i>Recent Requests</h5>
                    <a href="/head/appointments?filter={{ $filter }}&start_date={{ $startDate }}&end_date={{ $endDate }}&year={{ $year }}" class="btn btn-sm btn-outline-secondary fw-bold">View All</a>
                </div>
                <div class="card-body p-0 mt-3">
                    <table class="table table-hover align-middle">
                        <thead><tr><th class="ps-4">Student</th><th>Concern</th><th class="pe-4 text-end">Status</th></tr></thead>
                        <tbody>
                            @forelse($recentAppointments as $appt)
                                <tr>
                                    <td class="ps-4 fw-semibold small">{{ $appt->student->name ?? '—' }}</td>
                                    <td><span class="small text-muted">{{ $appt->concern_type ?? '—' }}</span></td>
                                    <td class="pe-4 text-end">
                                        @php $colors = ['Pending'=>'warning','Confirmed'=>'success','Completed'=>'primary','Cancelled'=>'danger','Rescheduled'=>'info']; $c = $colors[$appt->status] ?? 'secondary'; @endphp
                                        <span class="badge bg-{{ $c }}">{{ $appt->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No requests in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection