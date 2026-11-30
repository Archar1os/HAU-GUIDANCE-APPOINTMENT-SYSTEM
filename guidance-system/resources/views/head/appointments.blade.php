@extends('layouts.app')

@section('title', 'All Appointments')
@section('theme-color', '#800000')
@section('page-title', 'All Appointments')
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
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">All Appointments</h2>
            <p class="text-muted mb-0">Monitor appointment activity across the entire university.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-funnel text-primary"></i>
            <span class="small fw-semibold">Showing: {{ $dateLabel }}</span>
        </div>
    </div>

    {{-- Ultimate Filter Bar --}}
    <div class="card border-0 shadow-sm mb-4 bg-white p-3" style="border-left: 4px solid var(--theme-color) !important;">
        <form method="GET" action="/head/appointments" class="row g-2 align-items-end">
            <div class="col-md-3">
                <div class="btn-group w-100" role="group">
                    <a href="/head/appointments?filter=today" class="btn btn-outline-secondary btn-sm {{ $filter == 'today' ? 'active' : '' }}" style="{{ $filter == 'today' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Today</a>
                    <a href="/head/appointments?filter=week" class="btn btn-outline-secondary btn-sm {{ $filter == 'week' ? 'active' : '' }}" style="{{ $filter == 'week' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Week</a>
                    <a href="/head/appointments?filter=month" class="btn btn-outline-secondary btn-sm {{ $filter == 'month' ? 'active' : '' }}" style="{{ $filter == 'month' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">Month</a>
                    <a href="/head/appointments?filter=all" class="btn btn-outline-secondary btn-sm {{ $filter == 'all' ? 'active' : '' }}" style="{{ $filter == 'all' ? 'background-color: #800000; color: white; border-color: #800000;' : '' }}">All</a>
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
            <div class="col-md-3">
                <div class="input-group input-group-sm">
                    <input type="date" name="date_from" class="form-control" value="{{ $startDate }}" required>
                    <span class="input-group-text bg-light text-muted">to</span>
                    <input type="date" name="date_to" class="form-control" value="{{ $endDate }}" required>
                </div>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['Pending','Confirmed','Completed','Cancelled','Rescheduled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm text-white w-100 fw-bold" style="background-color: #800000;">Filter</button>
                <a href="/head/appointments" class="btn btn-sm btn-light border fw-bold" title="Clear Filters"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>
    </div>

    {{-- Dynamic Stats based on filter --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-light bg-opacity-50">
                <p class="text-muted small fw-bold text-uppercase mb-1">Total Found</p>
                <h4 class="fw-bold mb-0 text-dark">{{ $totalFound }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-warning bg-opacity-10">
                <p class="text-warning text-opacity-75 small fw-bold text-uppercase mb-1">Pending</p>
                <h4 class="fw-bold mb-0 text-warning">{{ $pendingFound }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-primary bg-opacity-10">
                <p class="text-primary text-opacity-75 small fw-bold text-uppercase mb-1">Completed</p>
                <h4 class="fw-bold mb-0 text-primary">{{ $completedFound }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-danger bg-opacity-10">
                <p class="text-danger text-opacity-75 small fw-bold text-uppercase mb-1">Cancelled</p>
                <h4 class="fw-bold mb-0 text-danger">{{ $cancelledFound }}</h4>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Counselor</th>
                            <th>Scheduled</th>
                            <th>Mode</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $a)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold">{{ $a->student->name ?? '—' }}</div>
                                    @if($a->is_urgent) <span class="badge bg-danger mt-1">URGENT</span> @endif
                                </td>
                                <td>{{ $a->counselor->name ?? '—' }}</td>
                                <td class="small">{{ \Carbon\Carbon::parse($a->scheduled_at)->format('M d, Y H:i') }}</td>
                                <td>{{ $a->consultation_type }}</td>
                                <td>
                                    @php $colors = ['Pending'=>'warning','Confirmed'=>'success','Completed'=>'primary','Cancelled'=>'danger','Rescheduled'=>'info']; $c = $colors[$a->status] ?? 'secondary'; @endphp
                                    <span class="badge bg-{{ $c }}">{{ $a->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-2 d-block mb-2"></i> No appointments match your filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="mt-3">{{ $appointments->links() }}</div>
@endsection