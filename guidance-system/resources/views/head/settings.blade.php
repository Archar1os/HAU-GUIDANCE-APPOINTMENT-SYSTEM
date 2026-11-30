@extends('layouts.app')

@section('title', 'Settings')
@section('theme-color', '#800000')
@section('page-title', 'My Account')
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
    <div class="profile-header">
        <div class="profile-avatar-large">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div>
            <h3 class="fw-bold mb-1">{{ Auth::user()->name }}</h3>
            <p class="text-muted mb-2"><i class="bi bi-envelope me-2"></i> {{ Auth::user()->email }}</p>
            <span class="badge bg-danger rounded-pill px-3 py-1">Head of Guidance</span>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white p-0 border-bottom">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile" type="button"><i class="bi bi-person me-2"></i>Profile Information</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button"><i class="bi bi-shield-lock me-2"></i>Security & Password</button></li>
            </ul>
        </div>
        <div class="card-body p-4 p-md-5">
            <div class="tab-content">
                <div class="tab-pane fade show active" id="profile">
                    <h5 class="fw-bold mb-4">Update Profile Details</h5>
                    <form method="POST" action="/settings/profile">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">HAU Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                            </div>
                        </div>
                        <div class="mt-4"><button type="submit" class="btn btn-primary-custom shadow-sm">Save Changes</button></div>
                    </form>
                </div>
                <div class="tab-pane fade" id="security">
                    <h5 class="fw-bold mb-4">Change Password</h5>
                    <form method="POST" action="/settings/password">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <div class="mt-4"><button type="submit" class="btn btn-primary-custom shadow-sm">Update Password</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection