@extends('layouts.app')

@section('title', 'Counselor Assignments')
@section('theme-color', '#800000')
@section('page-title', 'Counselor Assignments')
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
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-end mb-4 mt-2 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Counselor Assignments</h2>
            <p class="text-muted mb-0">Manage department assignments. Every change is logged for accountability.</p>
        </div>
        <div class="badge bg-white border text-dark px-3 py-2 shadow-sm d-flex align-items-center gap-2">
            <i class="bi bi-shield-check text-success"></i>
            <span class="small fw-semibold">Audit trail active</span>
        </div>
    </div>

    {{-- Summary Stats --}}
    @php
        $assignedCount = $currentAssignments->count();
        $totalCount = $counselors->count();
        $unassignedCount = $totalCount - $assignedCount;
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Total Counselors</p>
                        <h3 class="mb-0 fw-bold">{{ $totalCount }}</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Currently Assigned</p>
                        <h3 class="mb-0 fw-bold text-success">{{ $assignedCount }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-circle-fill"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1 fw-semibold small text-uppercase">Unassigned</p>
                        <h3 class="mb-0 fw-bold text-warning">{{ $unassignedCount }}</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-exclamation-circle-fill"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Counselors Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom pt-4 px-4 pb-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-muted"></i>Department Counselors</h5>
                <span class="text-muted small">{{ $totalCount }} registered</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 35%;">Counselor</th>
                            <th style="width: 20%;">Department</th>
                            <th style="width: 15%;">Active Since</th>
                            <th style="width: 10%;" class="text-center">Cases</th>
                            <th class="text-end pe-4" style="width: 20%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($counselors as $c)
                            @php $current = $currentAssignments[$c->id] ?? null; @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="student-avatar" style="width: 42px; height: 42px; font-size: 0.95rem;">
                                            {{ strtoupper(substr($c->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-semibold">{{ $c->name }}</div>
                                            <div class="small text-muted">{{ $c->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($current)
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2">
                                            <i class="bi bi-building me-1"></i>{{ $current->department }}
                                        </span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3 py-2">
                                            <i class="bi bi-dash-circle me-1"></i>Unassigned
                                        </span>
                                    @endif
                                </td>
                                <td class="small text-muted">
                                    {{ $current ? $current->effective_from->format('M d, Y') : '—' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary rounded-pill px-3">{{ $c->appointments_count }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <button class="btn btn-sm btn-primary-custom fw-bold" data-bs-toggle="modal" data-bs-target="#assignModal{{ $c->id }}">
                                            <i class="bi bi-pencil-square me-1"></i> {{ $current ? 'Reassign' : 'Assign' }}
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary fw-bold" data-bs-toggle="modal" data-bs-target="#historyModal{{ $c->id }}" title="View assignment history">
                                            <i class="bi bi-clock-history"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                                        <h6 class="fw-bold">No counselors registered yet</h6>
                                        <p class="small mb-0">Counselors will appear here once their accounts are created.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ⚠️ MODALS ARE NOW PLACED HERE, COMPLETELY OUTSIDE THE TABLE --}}
    @foreach($counselors as $c)
        @php $current = $currentAssignments[$c->id] ?? null; @endphp

        {{-- Assign / Reassign Modal --}}
        <div class="modal fade" id="assignModal{{ $c->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <form method="POST" action="{{ $current ? '/head/counselors/reassign/'.$c->id : '/head/counselors/assign' }}">
                        @csrf
                        @if(!$current)
                            <input type="hidden" name="counselor_user_id" value="{{ $c->id }}">
                        @endif

                        <div class="modal-header border-0 pb-0">
                            <div class="d-flex align-items-center gap-3">
                                <div class="student-avatar" style="width: 50px; height: 50px; font-size: 1.2rem;">
                                    {{ strtoupper(substr($c->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="modal-title fw-bold mb-0">{{ $current ? 'Reassign' : 'Assign' }} Counselor</h5>
                                    <p class="text-muted mb-0 small">{{ $c->name }}</p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body pt-4">
                            @if($current)
                                <div class="alert alert-info border-0 bg-info bg-opacity-10 small mb-3">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Currently assigned to <strong>{{ $current->department }}</strong> since {{ $current->effective_from->format('M d, Y') }}
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label fw-bold">Department <span class="text-danger">*</span></label>
                                <select name="department" class="form-select" required>
                                    <option value="" disabled {{ !$current ? 'selected' : '' }}>— Select a department —</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d }}" @selected($current && $current->department === $d)>{{ $d }}</option>
                                    @endforeach
                                </select>
                                <div class="form-text small">Select the department this counselor will handle.</div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label fw-bold">Reason <span class="text-muted fw-normal">(optional)</span></label>
                                <textarea name="reason" class="form-control" rows="2" placeholder="e.g., Rebalancing caseload after staff turnover"></textarea>
                            </div>
                        </div>

                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary-custom fw-bold px-4">
                                <i class="bi bi-check-lg me-1"></i> Save Assignment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- History Modal --}}
        <div class="modal fade" id="historyModal{{ $c->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold"><i class="bi bi-clock-history me-2 text-muted"></i>Assignment History</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pt-3">
                        <p class="text-muted small mb-3">{{ $c->name }} — {{ $c->email }}</p>

                        @php $records = $history[$c->id] ?? collect(); @endphp
                        @if($records->isEmpty())
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                <p class="small mb-0">No assignment records yet.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="small text-uppercase">Period</th>
                                            <th class="small text-uppercase">Department</th>
                                            <th class="small text-uppercase">Change</th>
                                            <th class="small text-uppercase">By</th>
                                            <th class="small text-uppercase">Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($records as $h)
                                            <tr>
                                                <td class="small">
                                                    {{ $h->effective_from->format('M d, Y') }}
                                                    @if($h->effective_to)
                                                        <br><span class="text-muted">→ {{ $h->effective_to->format('M d, Y') }}</span>
                                                    @else
                                                        <br><span class="badge bg-success bg-opacity-10 text-success mt-1" style="font-size: 0.65rem;">ACTIVE</span>
                                                    @endif
                                                </td>
                                                <td class="small fw-semibold">{{ $h->department }}</td>
                                                <td>
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border" style="font-size: 0.7rem;">
                                                        {{ $h->change_type }}
                                                    </span>
                                                </td>
                                                <td class="small">{{ $h->changedBy->name ?? '—' }}</td>
                                                <td class="small text-muted">{{ $h->reason ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection