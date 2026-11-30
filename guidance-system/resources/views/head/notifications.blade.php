@extends('layouts.app')

@section('title', 'Notification Log')
@section('theme-color', '#800000')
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
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Notification Log</h2>
        <p class="text-muted mb-0">Track email, SMS, and Microsoft Teams delivery attempts (FR-15).</p>
    </div>

    <form method="GET" class="card border-0 shadow-sm p-3 mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Channel</label>
                <select name="channel" class="form-select form-select-sm">
                    <option value="">All Channels</option>
                    @foreach(['email','sms','teams'] as $c)
                        <option value="{{ $c }}" @selected(request('channel') == $c)>{{ strtoupper($c) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Statuses</option>
                    @foreach(['Queued','Sent','Failed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary-custom btn-sm w-100">Filter</button>
                <a href="/head/notifications" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Sent At</th>
                        <th>Recipient</th>
                        <th>Channel</th>
                        <th>Event</th>
                        <th>Subject</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($notifications as $n)
                        <tr>
                            <td class="ps-4 small text-muted">{{ $n->created_at->format('M d, Y H:i') }}</td>
                            <td>
                                <div class="fw-semibold small">{{ $n->recipient->name ?? '—' }}</div>
                                <div class="text-muted small">{{ $n->recipient->email ?? '' }}</div>
                            </td>
                            <td>
                                @php
                                    $icons = ['email'=>'envelope','sms'=>'chat-dots','teams'=>'microsoft-teams'];
                                @endphp
                                <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                    <i class="bi bi-{{ $icons[$n->channel] ?? 'bell' }} me-1"></i>{{ strtoupper($n->channel) }}
                                </span>
                            </td>
                            <td class="small">{{ $n->event_type }}</td>
                            <td class="small text-muted">{{ $n->subject ?? '—' }}</td>
                            <td>
                                @php $sc = ['Queued'=>'warning','Sent'=>'success','Failed'=>'danger'][$n->status] ?? 'secondary'; @endphp
                                <span class="badge bg-{{ $sc }}">{{ $n->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No notifications sent yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $notifications->links() }}</div>
@endsection