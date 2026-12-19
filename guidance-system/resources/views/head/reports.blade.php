@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('theme-color', '#2e7d32')
@section('page-title', 'Reports & Analytics')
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
        <h2 class="fw-bold mb-1" style="font-size: 2rem;">Reports & Analytics</h2>
        <p class="text-muted mb-0">High-level insights on appointment volumes and counselor workloads.</p>
    </div>

    <div class="row g-4 mb-4">
        <!-- Overall Status -->
        <div class="col-md-4">
            <div class="card stat-card h-100 p-4">
                <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Appointments by Status</h5>
                @foreach($statusCounts as $status => $count)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">{{ $status }}</span>
                        <span class="badge bg-secondary rounded-pill px-3">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Monthly Trends -->
        <div class="col-md-4">
            <div class="card stat-card h-100 p-4">
                <h5 class="fw-bold mb-4" style="font-family: 'Playfair Display', serif;">Last 6 Months</h5>
                @forelse($monthly as $month => $count)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">{{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</span>
                        <span class="badge badge-soft-success rounded-pill px-3">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-muted small">No data available.</p>
                @endforelse
            </div>
        </div>

        <!-- Feedback -->
        <div class="col-md-4">
            <div class="card stat-card h-100 p-4 text-center d-flex flex-column justify-content-center">
                <h5 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif;">Student Feedback</h5>
                <h1 class="display-3 fw-bold text-success mb-0">{{ number_format($feedbackAvg, 1) }}</h1>
                <p class="text-muted fw-semibold">Average Rating (out of 5)</p>
            </div>
        </div>
    </div>

    <!-- Workload Table -->
    <div class="table-container mt-4">
        <div class="px-4 pt-4 pb-2"><h5 class="fw-bold"><i class="bi bi-person-lines-fill me-2 text-muted"></i>Counselor Workload</h5></div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th class="ps-4">Counselor</th><th>Total Appointments Handled</th></tr></thead>
                <tbody>
                    @foreach($workload as $w)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $w->name }}</td>
                            <td><span class="badge bg-secondary rounded-pill px-3">{{ $w->total }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection