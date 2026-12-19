@extends('layouts.app')

@section('title', 'Audit Log')
@section('theme-color', '#2e7d32')
@section('page-title', 'System Audit Log')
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
    <div class="mb-4 mt-2">
        <h2 class="fw-bold mb-1" style="font-size: 2rem;">Audit Log</h2>
        <p class="text-muted mb-0">Track all sensitive actions for accountability (RA 10173 Compliance).</p>
    </div>

    <div class="card border-0 shadow-sm mb-4 bg-white p-3" style="border-radius: 15px;">
        <form method="GET" action="/head/audit-log" class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="event_type" class="form-select form-select-sm">
                    <option value="">All Event Types</option>
                    @foreach($eventTypes as $type)
                        <option value="{{ $type }}" @selected(request('event_type') == $type)>{{ ucwords(str_replace('_', ' ', $type)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="actor_id" class="form-select form-select-sm">
                    <option value="">All Actors</option>
                    @foreach($actors as $actor)
                        <option value="{{ $actor->id }}" @selected(request('actor_id') == $actor->id)>{{ $actor->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-sm text-white w-100 fw-bold" style="background-color: var(--theme-color); border-radius: 8px;">Filter Logs</button>
            </div>
        </form>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-4">Timestamp</th><th>Actor</th><th>Event</th><th class="pe-4">Description</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-4 small">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                            <td class="fw-semibold small">{{ $log->actor->name ?? 'System' }}</td>
                            <td><span class="badge bg-secondary">{{ $log->event_type }}</span></td>
                            <td class="small text-muted pe-4">{{ $log->description }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted">No logs found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages()) <div class="mt-4">{{ $logs->links() }}</div> @endif
    </div>
@endsection