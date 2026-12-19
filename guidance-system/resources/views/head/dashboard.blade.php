@extends('layouts.app')

@section('title', 'Head of Guidance Dashboard')
@section('theme-color', '#2e7d32')
@section('page-title', 'Executive Overview')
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
    <div class="d-flex justify-content-between align-items-end mb-4 mt-2 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1" style="font-size: 2.2rem;">University Overview</h2>
            <p class="text-muted mb-0" style="font-size: 1.05rem;">Monitor the entire Guidance and Counseling Office operations.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2" style="border-radius: 12px;">
            <i class="bi bi-funnel text-success"></i>
            <span class="small fw-semibold">Showing: {{ $dateLabel }}</span>
        </div>
    </div>

    {{-- Bulletproof Dynamic Filter Bar --}}
    <div class="card border-0 shadow-sm mb-4 bg-white p-3 p-md-4" style="border-left: 4px solid var(--theme-color) !important; border-radius: 15px;">
        <form method="GET" action="/head" class="d-flex flex-wrap gap-3 align-items-end w-100">
            <!-- Quick Filters -->
            <div class="flex-grow-1" style="min-width: 220px;">
                <label class="form-label text-muted small fw-bold mb-1">Quick Date Filter</label>
                <div class="btn-group w-100" role="group">
                    <a href="/head?filter=today" class="btn btn-outline-secondary {{ $filter == 'today' ? 'active' : '' }}" style="{{ $filter == 'today' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Today</a>
                    <a href="/head?filter=week" class="btn btn-outline-secondary {{ $filter == 'week' ? 'active' : '' }}" style="{{ $filter == 'week' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Week</a>
                    <a href="/head?filter=month" class="btn btn-outline-secondary {{ $filter == 'month' ? 'active' : '' }}" style="{{ $filter == 'month' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">Month</a>
                    <a href="/head?filter=all" class="btn btn-outline-secondary {{ $filter == 'all' ? 'active' : '' }}" style="{{ $filter == 'all' ? 'background-color: var(--theme-color); color: white; border-color: var(--theme-color);' : '' }}">All</a>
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
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" required style="min-width: 120px;">
                    <span class="input-group-text bg-light text-muted px-2">to</span>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" required style="min-width: 120px;">
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex gap-2 flex-shrink-0" style="flex: 0 0 auto;">
                <button type="submit" class="btn text-white fw-bold px-4" style="background-color: var(--theme-color); border-radius: 8px;">
                    <i class="bi bi-filter me-1"></i> Apply
                </button>
                <a href="/head" class="btn btn-light border" style="border-radius: 8px;" title="Clear Filters">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Main Stats Row --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Appointments</p>
                        <h2 class="mb-0 fw-bold">{{ $totalAppointments }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">in selected period</small>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar2-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Pending Requests</p>
                        <h2 class="mb-0 fw-bold">{{ $pendingAppointments }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">awaiting action</small>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Urgent Cases</p>
                        <h2 class="mb-0 fw-bold">{{ $urgentCases }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">requires immediate care</small>
                    </div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <div class="card stat-card h-100 p-3 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Active Counselors</p>
                        <h2 class="mb-0 fw-bold">{{ $totalCounselors }}</h2>
                        <small class="text-muted" style="font-size: 0.7rem;">system-wide</small>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-people"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Counselor Workload --}}
        <div class="col-lg-7">
            <div class="table-container h-100">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-person-gear me-2 text-muted"></i>Counselor Workload ({{ $dateLabel }})</h5>
                    <a href="/head/counselors" class="btn btn-sm btn-outline-primary fw-bold" style="border-radius: 8px;">Manage</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-2">Counselor</th>
                                <th>Department</th>
                                <th>Cases in Period</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($counselors as $counselor)
                                @php $assignment = $currentAssignments[$counselor->id] ?? null; @endphp
                                <tr>
                                    <td class="ps-2">
                                        <div class="d-flex align-items-center">
                                            <div class="student-avatar">{{ strtoupper(substr($counselor->name, 0, 1)) }}</div>
                                            <div>
                                                <div class="fw-semibold">{{ $counselor->name }}</div>
                                                <div class="small text-muted">{{ $counselor->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($assignment)
                                            <span class="badge badge-soft-success">{{ $assignment->department }}</span>
                                        @else
                                            <span class="badge badge-soft-warning">Unassigned</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-secondary rounded-pill px-3">{{ $counselor->appointments_count }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No counselors registered.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Appointments --}}
        <div class="col-lg-5">
            <div class="table-container h-100">
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h5 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-muted"></i>Recent Requests</h5>
                    <a href="/head/appointments" class="btn btn-sm btn-outline-secondary fw-bold" style="border-radius: 8px;">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-2">Student</th>
                                <th>Concern</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAppointments as $appt)
                                <tr>
                                    <td class="ps-2 fw-semibold small">{{ $appt->student->name ?? '—' }}</td>
                                    <td><span class="small text-muted">{{ $appt->concern_type ?? '—' }}</span></td>
                                    <td class="text-end">
                                        @php $colors = ['Pending'=>'warning','Confirmed'=>'success','Completed'=>'primary','Cancelled'=>'danger','Rescheduled'=>'info']; $c = $colors[$appt->status] ?? 'secondary'; @endphp
                                        <span class="badge badge-soft-{{ $c }}">{{ $appt->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-4 text-muted">No requests in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection