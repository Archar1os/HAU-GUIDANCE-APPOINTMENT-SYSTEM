@extends('layouts.app')

@section('title', 'Follow-ups')
@section('theme-color', '#2e7d32') <!-- Changed to Green -->
@section('page-title', 'Follow-up Monitoring')
@section('role-title', 'Department Counselor')

@section('sidebar-links')
    <a href="/counselor" class="list-group-item {{ Request::is('counselor') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/counselor/case-notes" class="list-group-item {{ Request::is('counselor/case-notes') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Case Notes</a>
    <a href="/counselor/follow-ups" class="list-group-item {{ Request::is('counselor/follow-ups') ? 'active' : '' }}"><i class="bi bi-arrow-repeat"></i> Follow-ups</a>
    <a href="/counselor/settings" class="list-group-item {{ Request::is('counselor/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="mb-4 mt-2">
        <h2 class="fw-bold mb-1" style="font-size: 2rem;">Follow-up Monitoring</h2>
        <p class="text-muted mb-0" style="font-size: 1.05rem;">Track scheduled follow-ups and mark outcomes to maintain case continuity.</p>
    </div>

    <!-- Mobile Responsive Stats -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Scheduled</p><h2 class="mb-0 fw-bold">{{ $scheduledCount }}</h2></div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-calendar-event"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Completed</p><h2 class="mb-0 fw-bold text-success">{{ $completedCount }}</h2></div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check-all"></i></div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card stat-card h-100 p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div><p class="text-muted mb-1 fw-semibold small text-uppercase">Missed</p><h2 class="mb-0 fw-bold text-danger">{{ $missedCount }}</h2></div>
                    <div class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-circle"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Follow-ups Table -->
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Student</th>
                        <th>Scheduled For</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUps as $f)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="student-avatar">{{ strtoupper(substr($f->student->name, 0, 1)) }}</div>
                                    <div class="fw-semibold">{{ $f->student->name }}</div>
                                </div>
                            </td>
                            <td class="small fw-semibold">{{ $f->scheduled_at->format('M d, Y h:i A') }}</td>
                            <td class="small text-muted">{{ Str::limit($f->reason, 60) }}</td>
                            <td>
                                @php $colors = ['Scheduled'=>'warning','Completed'=>'success','Missed'=>'danger','Cancelled'=>'secondary']; @endphp
                                <span class="badge badge-soft-{{ $colors[$f->status] ?? 'secondary' }}">{{ $f->status }}</span>
                            </td>
                            <td class="text-end pe-4">
                                @if($f->status === 'Scheduled')
                                    <div class="d-flex gap-1 justify-content-end">
                                        <button class="btn btn-sm btn-success fw-bold" style="border-radius: 8px;" data-bs-toggle="modal" data-bs-target="#completeModal{{ $f->id }}">
                                            <i class="bi bi-check-lg"></i> Complete
                                        </button>
                                        <form method="POST" action="/counselor/follow-ups/{{ $f->id }}/missed" class="d-inline" onsubmit="return confirm('Mark as missed?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-danger fw-bold" style="border-radius: 8px;" title="Mark missed"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                        <form method="POST" action="/counselor/follow-ups/{{ $f->id }}/cancel" class="d-inline" onsubmit="return confirm('Cancel this follow-up?')">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-secondary fw-bold" style="border-radius: 8px;" title="Cancel"><i class="bi bi-slash-circle"></i></button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">
                                        @if($f->completed_at) Completed {{ $f->completed_at->diffForHumans() }} @else — @endif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 80px; height: 80px;">
                                    <i class="bi bi-arrow-repeat fs-1 text-muted"></i>
                                </div>
                                <h5 class="fw-bold">No follow-ups scheduled yet</h5>
                                <p class="small mb-0">When you schedule a follow-up from a completed session, it will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modals Moved Outside the Table (This prevents them from getting cut off on mobile) --}}
    @foreach($followUps as $f)
        @if($f->status === 'Scheduled')
            <div class="modal fade" id="completeModal{{ $f->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow" style="border-radius: 20px;">
                        <form method="POST" action="/counselor/follow-ups/{{ $f->id }}/complete">
                            @csrf
                            <div class="modal-header bg-success bg-opacity-10 border-0 pb-0">
                                <h5 class="modal-title fw-bold text-success"><i class="bi bi-check-all me-2"></i>Complete Follow-up</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body pt-3">
                                <p class="text-muted mb-3 small">Student: <strong class="text-dark">{{ $f->student->name }}</strong></p>
                                <label class="form-label fw-bold">Outcome Notes</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="How did the follow-up go?"></textarea>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success fw-bold">Mark as Completed</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection