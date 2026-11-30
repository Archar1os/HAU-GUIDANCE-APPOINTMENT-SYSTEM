@extends('layouts.app')

@section('title', 'Settings')
@section('theme-color', '#800000')
@section('page-title', 'My Account')
@section('role-title', 'Department Counselor')

@section('sidebar-links')
    <a href="/counselor" class="list-group-item {{ Request::is('counselor') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/counselor/case-notes" class="list-group-item {{ Request::is('counselor/case-notes') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Case Notes</a>
    <a href="/counselor/follow-ups" class="list-group-item {{ Request::is('counselor/follow-ups') ? 'active' : '' }}"><i class="bi bi-arrow-repeat"></i> Follow-ups</a>
    <a href="/counselor/settings" class="list-group-item {{ Request::is('counselor/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="profile-header">
        <div class="profile-avatar-large">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
        <div>
            <h3 class="fw-bold mb-1">{{ Auth::user()->name }}</h3>
            <p class="text-muted mb-2"><i class="bi bi-envelope me-2"></i> {{ Auth::user()->email }}</p>
            <span class="badge bg-danger rounded-pill px-3 py-1">Department Counselor</span>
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
                    <form method="POST" action="/counselor/settings/profile">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">HAU Email Address</label>
                                <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                        <div class="mt-4"><button type="submit" class="btn btn-primary-custom shadow-sm">Save Changes</button></div>
                    </form>
                </div>
                <div class="tab-pane fade" id="security">
                    <h5 class="fw-bold mb-4">Change Password</h5>
                    <form method="POST" action="/counselor/settings/password">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                                @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">New Password</label>
                                <input type="password" name="password" class="form-control" required>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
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