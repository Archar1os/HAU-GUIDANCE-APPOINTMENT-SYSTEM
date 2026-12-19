@extends('layouts.app')

@section('title', 'IT Admin Dashboard')
@section('theme-color', '#2c3e50')
@section('page-title', 'System Administration')
@section('role-title', 'IT Administrator')

@section('sidebar-links')
    <a href="/admin" class="list-group-item {{ Request::is('admin') ? 'active' : '' }}"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/settings" class="list-group-item {{ Request::is('admin/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" style="border-radius: 15px;" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 mt-3 gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="font-size: 2rem;">User Management</h2>
            <p class="text-muted mb-0">Manage student, counselor, and head accounts.</p>
        </div>
        <button class="btn btn-primary-custom shadow-sm" data-bs-toggle="modal" data-bs-target="#createStaffModal">
            <i class="bi bi-person-plus-fill me-1"></i> Create Staff Account
        </button>
    </div>

    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Students</p><h2 class="mb-0 fw-bold">{{ $totalStudents }}</h2></div><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-mortarboard"></i></div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Counselors</p><h2 class="mb-0 fw-bold">{{ $totalCounselors }}</h2></div><div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-badge"></i></div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Heads</p><h2 class="mb-0 fw-bold">{{ $totalHeads }}</h2></div><div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-star"></i></div></div></div></div>
        <div class="col-6 col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Suspended</p><h2 class="mb-0 fw-bold">{{ $suspendedAccounts }}</h2></div><div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-slash-circle"></i></div></div></div></div>
    </div>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-4">Name</th><th>Email</th><th>Role</th><th>Status</th><th class="text-end pe-4">Action</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($user->role) }}</span></td>
                            <td>
                                @if($user->account_status == 'Active')
                                    <span class="badge badge-soft-success">Active</span>
                                @else
                                    <span class="badge badge-soft-danger">Suspended</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($user->role !== 'admin')
                                    <form method="POST" action="/admin/toggle-status/{{ $user->id }}">
                                        @csrf
                                        @if($user->account_status == 'Active')
                                            <button class="btn btn-sm btn-outline-danger fw-bold" style="border-radius: 8px;" onclick="return confirm('Suspend this account?')"><i class="bi bi-slash-circle"></i> Suspend</button>
                                        @else
                                            <button class="btn btn-sm btn-outline-success fw-bold" style="border-radius: 8px;"><i class="bi bi-check-circle"></i> Activate</button>
                                        @endif
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Create Staff Modal -->
    <div class="modal fade" id="createStaffModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <form method="POST" action="/admin/create-staff">@csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Create Staff Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-4">
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold text-muted small">Last Name</label><input type="text" name="last_name" class="form-control" required></div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold text-muted small">First Name</label><input type="text" name="first_name" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-bold text-muted small">HAU Email</label><input type="email" name="email" class="form-control" placeholder="name@hau.edu.ph" required></div>
                    <div class="alert alert-info py-2 small mb-3 border-0 bg-info bg-opacity-10" style="border-radius: 12px;">
                        <i class="bi bi-info-circle-fill"></i> A secure password will be generated automatically.
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted small">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="counselor">Department Counselor</option>
                                <option value="head">Head of Guidance</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3"><label class="form-label fw-bold text-muted small">Department (Optional)</label><input type="text" name="department" class="form-control" placeholder="e.g. SOC"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="submit" class="btn btn-primary-custom fw-bold px-4">Create Account</button>
                </div>
            </form>
        </div></div>
    </div>
@endsection