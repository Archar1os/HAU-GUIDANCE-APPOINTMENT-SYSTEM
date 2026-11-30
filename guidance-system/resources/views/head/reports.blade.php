@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('theme-color', '#800000')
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
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Reports & Analytics</h2>
        <p class="text-muted mb-0">Data-driven insights for the Guidance and Counseling Office.</p>
    </div>

    {{-- Status Distribution --}}
    <div class="row g-4 mb-4">
        @php
            $total = $statusCounts->sum() ?: 1;
            $statusMeta = [
                'Pending' => ['warning', 'hourglass-split'],
                'Confirmed' => ['success', 'calendar-check'],
                'Completed' => ['primary', 'check-all'],
                'Cancelled' => ['danger', 'x-circle'],
                'Rescheduled' => ['info', 'arrow-repeat'],
            ];
        @endphp
        @foreach($statusMeta as $status => [$color, $icon])
            @php $count = $statusCounts[$status] ?? 0; $pct = round(($count / $total) * 100); @endphp
            <div class="col-md">
                <div class="card stat-card h-100 p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="text-muted mb-0 fw-semibold small">{{ $status }}</p>
                        <div class="stat-icon bg-{{ $color }} bg-opacity-10 text-{{ $color }}"><i class="bi bi-{{ $icon }}"></i></div>
                    </div>
                    <h2 class="fw-bold mb-0">{{ $count }}</h2>
                    <div class="progress mt-2" style="height:6px;">
                        <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                    </div>
                    <small class="text-muted">{{ $pct }}% of total</small>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Counselor Workload --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white pt-4 px-4 pb-0 border-bottom-0">
                    <h5 class="fw-bold"><i class="bi bi-bar-chart me-2 text-muted"></i>Counselor Workload</h5>
                </div>
                <div class="card-body p-4">
                    @php $maxLoad = $workload->max('total') ?: 1; @endphp
                    @foreach($workload as $w)
                        @php $pct = round(($w->total / $maxLoad) * 100); @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-semibold small">{{ $w->name }}</span>
                                <span class="text-muted small">{{ $w->total }} appointments</span>
                            </div>
                            <div class="progress" style="height:8px;">
                                <div class="progress-bar" style="width: {{ $pct }}%; background-color: var(--theme-color);"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Monthly Trend --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white pt-4 px-4 pb-0 border-bottom-0">
                    <h5 class="fw-bold"><i class="bi bi-graph-up me-2 text-muted"></i>Last 6 Months</h5>
                </div>
                <div class="card-body p-4">
                    @php $maxMonthly = $monthly->max() ?: 1; @endphp
                    <div class="d-flex align-items-end gap-2" style="height: 200px;">
                        @foreach($monthly as $month => $count)
                            @php $height = round(($count / $maxMonthly) * 100); @endphp
                            <div class="flex-fill text-center" style="height: 100%; display: flex; flex-direction: column; justify-content: flex-end;">
                                <div class="small fw-bold mb-1">{{ $count }}</div>
                                <div style="height: {{ $height }}%; background-color: var(--theme-color); border-radius: 6px 6px 0 0; min-height: 8px; opacity: 0.85;"></div>
                                <div class="small text-muted mt-1">{{ \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M') }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Feedback Summary --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white pt-4 px-4 pb-0 border-bottom-0">
                    <h5 class="fw-bold"><i class="bi bi-star me-2 text-muted"></i>Student Feedback</h5>
                </div>
                <div class="card-body p-4">
                    @if($feedbackAvg > 0)
                        <div class="text-center">
                            <h1 class="display-3 fw-bold" style="color: var(--theme-color);">{{ number_format($feedbackAvg, 1) }}</h1>
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= round($feedbackAvg) ? '-fill' : '' }} fs-4" style="color: #f5b301;"></i>
                                @endfor
                            </div>
                            <p class="text-muted small">Average rating from post-session feedback</p>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-chat-square-text fs-1 d-block mb-2"></i>
                            No feedback received yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Export --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white pt-4 px-4 pb-0 border-bottom-0">
                    <h5 class="fw-bold"><i class="bi bi-download me-2 text-muted"></i>Export Reports</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small">Generate printable reports for office records and administrative meetings.</p>
                    <button class="btn btn-outline-dark w-100 mb-2" onclick="window.print()"><i class="bi bi-printer me-2"></i> Print This Page</button>
                    <a href="/head/appointments" class="btn btn-outline-dark w-100"><i class="bi bi-table me-2"></i> View Full Appointment Table</a>
                </div>
            </div>
        </div>
    </div>
@endsection