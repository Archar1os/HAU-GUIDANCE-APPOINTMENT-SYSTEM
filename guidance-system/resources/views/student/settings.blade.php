@extends('layouts.app')

@section('title', 'Student Settings')
@section('theme-color', '#800000') <!-- HAU Maroon -->
@section('page-title', 'Account Settings')
@section('role-title', 'Student')

@section('sidebar-links')
    <a href="/student" class="list-group-item {{ Request::is('student') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/appointments/create" class="list-group-item {{ Request::is('appointments/create') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
    <a href="/student/settings" class="list-group-item {{ Request::is('student/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-lg-9">
            
            <div class="profile-header">
                <div class="profile-avatar-large">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div>
                    <h3 class="fw-bold mb-1" style="font-family: 'Playfair Display', serif;">{{ Auth::user()->name }}</h3>
                    <p class="text-muted mb-2"><i class="bi bi-envelope me-2"></i> {{ Auth::user()->email }}</p>
                    <span class="badge badge-soft-primary rounded-pill px-3 py-1" style="background-color: rgba(128,0,0,0.1); color: var(--theme-color);">Student</span>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white p-0 border-bottom">
                    <ul class="nav nav-tabs px-3 pt-3 border-bottom-0" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active fw-bold" data-bs-toggle="tab" data-bs-target="#profile" type="button"><i class="bi bi-person me-2"></i>My Profile</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link fw-bold" data-bs-toggle="tab" data-bs-target="#security" type="button"><i class="bi bi-shield-lock me-2"></i>Security</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show border-0 mb-4" style="border-radius: 12px;" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" style="border-radius: 12px;" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="tab-content">
                        
                        <div class="tab-pane fade show active" id="profile">
                            <h5 class="fw-bold mb-4">Update Profile Details</h5>
                            <form method="POST" action="/settings/profile">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Full Name</label>
                                        <input type="text" name="name" class="form-control form-control-lg" value="{{ Auth::user()->name }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">HAU Student Email</label>
                                        <input type="email" name="email" class="form-control form-control-lg" value="{{ Auth::user()->email }}" required>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn text-white fw-bold px-4 py-2" style="background-color: var(--theme-color); border-radius: 8px;">Save Changes</button>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="security">
                            <h5 class="fw-bold mb-4">Change Password</h5>
                            <form method="POST" action="/settings/password">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-12">
                                        <label class="form-label fw-bold text-muted small">Current Password</label>
                                        <input type="password" name="current_password" class="form-control form-control-lg" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">New Password</label>
                                        <input type="password" name="password" class="form-control form-control-lg" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-muted small">Confirm New Password</label>
                                        <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button type="submit" class="btn text-white fw-bold px-4 py-2" style="background-color: var(--theme-color); border-radius: 8px;">Update Password</button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection