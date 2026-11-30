@extends('layouts.app')

@section('title', 'IT Admin Dashboard')
@section('theme-color', '#2c3e50') <!-- Changes to Dark Blue -->
@section('page-title', 'System Administration')
@section('role-title', 'IT Administrator')

@section('sidebar-links')
    <a href="/admin" class="list-group-item {{ Request::is('admin') ? 'active' : '' }}"><i class="bi bi-people"></i> User Management</a>
    <a href="/admin/settings" class="list-group-item {{ Request::is('admin/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 mt-2">
        <div>
            <h2 class="fw-bold mb-1">User Management</h2>
            <p class="text-muted mb-0">Manage all student, counselor, and head accounts.</p>
        </div>
        <button class="btn text-white fw-bold" style="background-color: #2c3e50;" data-bs-toggle="modal" data-bs-target="#createStaffModal">
            <i class="bi bi-person-plus-fill me-1"></i> Create Staff Account
        </button>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Students</p><h2 class="mb-0 fw-bold">{{ $totalStudents }}</h2></div><div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-mortarboard"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Counselors</p><h2 class="mb-0 fw-bold">{{ $totalCounselors }}</h2></div><div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-person-badge"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Heads</p><h2 class="mb-0 fw-bold">{{ $totalHeads }}</h2></div><div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-star"></i></div></div></div></div>
        <div class="col-md-3"><div class="card stat-card h-100 p-3"><div class="d-flex justify-content-between align-items-center"><div><p class="text-muted mb-1 fw-semibold small text-uppercase">Suspended</p><h2 class="mb-0 fw-bold">{{ $suspendedAccounts }}</h2></div><div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-slash-circle"></i></div></div></div></div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover align-middle">
                <thead><tr><th class="ps-4">Name</th><th>Email</th><th>Role</th><th>Department</th><th>Status</th><th class="text-end pe-4">Action</th></tr></thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->department ?? 'N/A' }}</td>
                            <td>
                                @if($user->account_status == 'Active')
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">Active</span>
                                @else
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">Suspended</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($user->role !== 'admin')
                                    <form method="POST" action="/admin/toggle-status/{{ $user->id }}">
                                        @csrf
                                        @if($user->account_status == 'Active')
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Suspend this account?')"><i class="bi bi-slash-circle"></i> Suspend</button>
                                        @else
                                            <button class="btn btn-sm btn-outline-success"><i class="bi bi-check-circle"></i> Activate</button>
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
@endsection