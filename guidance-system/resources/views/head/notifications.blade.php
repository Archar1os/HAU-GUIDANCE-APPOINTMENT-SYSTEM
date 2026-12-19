@extends('layouts.app')

@section('title', 'Notification Log')
@section('theme-color', '#2e7d32')
@section('page-title', 'Notification Log')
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
        <h2 class="fw-bold mb-1" style="font-size: 2rem;">Notification Log</h2>
        <p class="text-muted mb-0">Monitor Email, SMS, and Teams notification delivery statuses.</p>
    </div>

    <div class="card border-0 shadow-sm mb-4 bg-white p-3" style="border-radius: 15px;">
        <form method="GET" action="/head/notifications" class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="channel" class="form-select form-select-sm">
                    <option value="">All Channels</option>
                    @foreach(['Email', 'SMS', 'Teams'] as $ch)
                        <option value="{{ $ch }}" @selected(request('channel') == $ch)>{{ $ch }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    <option value="Sent" @selected(request('status') == 'Sent')>Sent</option>
                    <option value="Failed" @selected(request('status') == 'Failed')>Failed</option>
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
                <thead><tr><th class="ps-4">Timestamp</th><th>Recipient</th><th>Channel</th><th>Status</th><th class="pe-4">Message/Event</th></tr></thead>
                <tbody>
                    @forelse($notifications as $notif)
                        <tr>
                            <td class="ps-4 small">{{ $notif->created_at->format('M d, Y h:i A') }}</td>
                            <td class="fw-semibold small">{{ $notif->recipient->name ?? 'Unknown' }}</td>
                            <td><span class="badge bg-secondary">{{ $notif->channel }}</span></td>
                            <td>
                                @if($notif->status == 'Sent') <span class="badge badge-soft-success">Sent</span>
                                @elseif($notif->status == 'Failed') <span class="badge badge-soft-danger">Failed</span>
                                @else <span class="badge bg-secondary">{{ $notif->status }}</span> @endif
                            </td>
                            <td class="small text-muted pe-4 text-truncate" style="max-width: 300px;">{{ $notif->message ?? $notif->event_type }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-5 text-muted">No notifications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($notifications->hasPages()) <div class="mt-4">{{ $notifications->links() }}</div> @endif
    </div>
@endsection