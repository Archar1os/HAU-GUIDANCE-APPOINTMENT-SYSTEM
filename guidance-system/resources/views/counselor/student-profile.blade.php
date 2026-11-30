@extends('layouts.app')

@section('title', 'Student Profile')
@section('theme-color', '#800000')
@section('page-title', 'Student Case File')
@section('role-title', 'Department Counselor')

@section('sidebar-links')
    <a href="/counselor" class="list-group-item {{ Request::is('counselor') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/counselor/case-notes" class="list-group-item {{ Request::is('counselor/case-notes') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Case Notes</a>
    <a href="/counselor/settings" class="list-group-item {{ Request::is('counselor/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="mb-4">
        <a href="/counselor" class="btn btn-outline-secondary btn-sm fw-bold mb-3"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="profile-header">
        <div class="profile-avatar-large">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
        <div>
            <h3 class="fw-bold mb-1">{{ $student->name }}</h3>
            <p class="text-muted mb-1"><i class="bi bi-envelope me-2"></i> {{ $student->email }}</p>
            <p class="text-muted mb-0"><i class="bi bi-person-badge me-2"></i> Student ID: {{ $student->student_identifier ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4"><div class="card stat-card p-3 border-start border-4 border-primary"><p class="text-muted small fw-bold text-uppercase mb-1">Total Sessions</p><h3 class="fw-bold mb-0">{{ $appointments->count() }}</h3></div></div>
        <div class="col-md-4"><div class="card stat-card p-3 border-start border-4 border-success"><p class="text-muted small fw-bold text-uppercase mb-1">Completed</p><h3 class="fw-bold mb-0">{{ $completedCount }}</h3></div></div>
        <div class="col-md-4"><div class="card stat-card p-3 border-start border-4 border-danger"><p class="text-muted small fw-bold text-uppercase mb-1">Cancelled</p><h3 class="fw-bold mb-0">{{ $cancelledCount }}</h3></div></div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white pt-4 px-4 pb-0">
            <h5 class="fw-bold"><i class="bi bi-clock-history me-2 text-muted"></i>Consultation History</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle">
                <thead><tr><th class="ps-4">Date</th><th>Mode</th><th>Reason / Urgency</th><th class="pe-4">Case Notes</th></tr></thead>
                <tbody>
                    @forelse($appointments as $appt)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('M d, Y') }}<br><small class="text-muted fw-normal">{{ \Carbon\Carbon::parse($appt->scheduled_at)->format('h:i A') }}</small></td>
                            <td>{{ $appt->consultation_type }}</td>
                            <td>
                                <div class="text-dark mb-1">{{ $appt->reason_for_consultation }}</div>
                                @if($appt->is_urgent) <span class="badge bg-danger text-white"><i class="bi bi-exclamation-triangle-fill"></i> URGENT CASE</span> @endif
                            </td>
                            <td class="pe-4">
                                @if($appt->caseRecord)
                                    <div class="notes-box">{{ $appt->caseRecord->session_notes }}</div>
                                @else
                                    <span class="text-muted fst-italic small">No notes recorded yet. ({{ $appt->status }})</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-5 text-muted">No previous consultations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection