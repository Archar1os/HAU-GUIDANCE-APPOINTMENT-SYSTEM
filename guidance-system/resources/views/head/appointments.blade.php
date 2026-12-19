@extends('layouts.app')

@section('title', 'All Appointments')
@section('theme-color', '#2e7d32')
@section('page-title', 'All Appointments')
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
    <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3 mt-2">
        <div>
            <h2 class="fw-bold mb-1" style="font-size: 2rem;">All Appointments</h2>
            <p class="text-muted mb-0">Monitor appointment activity across the entire university.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2" style="border-radius: 12px;">
            <i class="bi bi-funnel text-success"></i>
            <span class="small fw-semibold">Showing: {{ $dateLabel }}</span>
        </div>
    </div>

    {{-- Bulletproof Dynamic Filter Bar --}}
    <div class="card border-0 shadow-sm mb-4 bg-white p-3 p-md-4" style="border-left: 4px solid var(--theme-color) !important; border-radius: 15px;">
        <form method="GET" action="/head/appointments" class="d-flex flex-wrap gap-3 align-items-end w-100">
            <!-- Quick Filters -->
            <div class="flex-grow-1" style="min-width: 220px;">
                <label class="form-label text-muted small fw-bold mb-1">Quick Date Filter</label>
                <div class="btn-group w-100" role="group">
                    <a href="/head/appointments?filter=today" class="btn btn-outline-secondary {{ $filter == 'today' ? 'active' : '' }}" style="{{ $filter == 'today' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Today</a>
                    <a href="/head/appointments?filter=week" class="btn btn-outline-secondary {{ $filter == 'week' ? 'active' : '' }}" style="{{ $filter == 'week' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Week</a>
                    <a href="/head/appointments?filter=month" class="btn btn-outline-secondary {{ $filter == 'month' ? 'active' : '' }}" style="{{ $filter == 'month' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Month</a>
                    <a href="/head/appointments?filter=all" class="btn btn-outline-secondary {{ $filter == 'all' ? 'active' : '' }}" style="{{ $filter == 'all' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">All</a>
                </div>
            </div>
            
            <!-- Year -->
            <div style="flex: 1 1 100px; min-width: 110px;">
                <label class="form-label text-muted small fw-bold mb-1">Year</label>
                <select name="year" class="form-select" onchange="this.form.submit()">
                    <option value="">All Years</option>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            
            <!-- Date Range -->
            <div style="flex: 2 1 280px; min-width: 280px;">
                <label class="form-label text-muted small fw-bold mb-1">Custom Date Range</label>
                <div class="input-group">
                    <input type="date" name="date_from" class="form-control" value="{{ $startDate }}" style="min-width: 120px;">
                    <span class="input-group-text bg-light text-muted px-2">to</span>
                    <input type="date" name="date_to" class="form-control" value="{{ $endDate }}" style="min-width: 120px;">
                </div>
            </div>

            <!-- Status -->
            <div style="flex: 1 1 130px; min-width: 140px;">
                <label class="form-label text-muted small fw-bold mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach(['Pending','Confirmed','Completed','Cancelled','Rescheduled'] as $s)
                        <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex gap-2 flex-shrink-0" style="flex: 0 0 auto;">
                <button type="submit" class="btn text-white fw-bold px-4" style="background-color: var(--theme-color); border-radius: 8px;">
                    <i class="bi bi-filter me-1"></i> Apply
                </button>
                <a href="/head/appointments" class="btn btn-light border" style="border-radius: 8px;" title="Clear Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Dynamic Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-light">
                <p class="text-muted small fw-bold text-uppercase mb-1">Total Found</p>
                <h4 class="fw-bold mb-0 text-dark">{{ $totalFound }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-warning bg-opacity-10">
                <p class="text-warning text-opacity-75 small fw-bold text-uppercase mb-1">Pending</p>
                <h4 class="fw-bold mb-0 text-warning">{{ $pendingFound }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-primary bg-opacity-10">
                <p class="text-primary text-opacity-75 small fw-bold text-uppercase mb-1">Completed</p>
                <h4 class="fw-bold mb-0 text-primary">{{ $completedFound }}</h4>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-danger bg-opacity-10">
                <p class="text-danger text-opacity-75 small fw-bold text-uppercase mb-1">Cancelled</p>
                <h4 class="fw-bold mb-0 text-danger">{{ $cancelledFound }}</h4>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Student</th>
                        <th>Counselor</th>
                        <th>Scheduled</th>
                        <th>Mode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($appointments as $a)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold">{{ $a->student->name ?? '—' }}</div>
                                @if($a->is_urgent) <span class="badge badge-soft-danger mt-1" style="font-size: 0.65rem;">URGENT</span> @endif
                            </td>
                            <td>{{ $a->counselor->name ?? '—' }}</td>
                            <td class="small">{{ \Carbon\Carbon::parse($a->scheduled_at)->format('M d, Y h:i A') }}</td>
                            <td>
                                @if($a->consultation_type == 'Online')
                                    <span class="badge badge-soft-primary">Online</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">F2F</span>
                                @endif
                            </td>
                            <td>
                                @php $colors = ['Pending'=>'warning','Confirmed'=>'success','Completed'=>'primary','Cancelled'=>'danger','Rescheduled'=>'info']; $c = $colors[$a->status] ?? 'secondary'; @endphp
                                <span class="badge badge-soft-{{ $c }}">{{ $a->status }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 70px; height: 70px;">
                                    <i class="bi bi-inbox fs-2 text-muted"></i>
                                </div>
                                <h6 class="fw-bold">No appointments found</h6>
                                <p class="small mb-0">Try adjusting your filters to see more results.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($appointments->hasPages())
            <div class="d-flex justify-content-center mt-4 pt-3 border-top">
                {{ $appointments->links() }}
            </div>
        @endif
    </div>
@endsection