@extends('layouts.app')

@section('title', 'Audit Log')
@section('theme-color', '#800000')
@section('page-title', 'Audit Log')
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
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Audit Log</h2>
        <p class="text-muted mb-0">A tamper-evident trail of sensitive actions performed in the system (RA 10173 compliance).</p>
    </div>

    <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Event Type</label>
                <select name="event_type" class="form-select form-select-sm">
                    <option value="">All Events</option>
                    @foreach($eventTypes as $t)
                        <option value="{{ $t }}" @selected(request('event_type') == $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Actor</label>
                <select name="actor_id" class="form-select form-select-sm">
                    <option value="">All Users</option>
                    @foreach($actors as $a)
                        <option value="{{ $a->id }}" @selected(request('actor_id') == $a->id)>{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary-custom btn-sm w-100">Filter</button>
                <a href="/head/audit-log" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Timestamp</th>
                        <th>Actor</th>
                        <th>Event</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 small text-muted">{{ $log->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $log->actor->name ?? 'System' }}</div>
                                <div class="text-muted small">{{ $log->ip_address ?? '' }}</div>
                            </td>
                            <td><span class="badge bg-secondary">{{ $log->event_type }}</span></td>
                            <td class="small">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted">No audit events yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $logs->links() }}</div>
@endsection