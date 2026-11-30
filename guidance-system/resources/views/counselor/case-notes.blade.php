@extends('layouts.app')

@section('title', 'My Case Notes')
@section('theme-color', '#800000')
@section('page-title', 'Clinical Repository')
@section('role-title', 'Department Counselor')

@section('sidebar-links')
    <a href="/counselor" class="list-group-item {{ Request::is('counselor') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/counselor/case-notes" class="list-group-item {{ Request::is('counselor/case-notes') ? 'active' : '' }}"><i class="bi bi-journal-text"></i> Case Notes</a>
    <a href="/counselor/settings" class="list-group-item {{ Request::is('counselor/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-1">Case Notes Repository</h2>
            <p class="text-muted mb-0">A secure, historical record of all your counseling sessions.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: Notes Timeline -->
        <div class="col-lg-8">
            <div class="search-bar bg-white p-3 rounded-3 shadow-sm border mb-4 d-flex align-items-center">
                <i class="bi bi-search text-muted ms-2 me-3"></i>
                <input type="text" class="form-control border-0 shadow-none" placeholder="Search by student name, keyword, or date...">
            </div>

            <div class="timeline" style="position: relative; padding-left: 3rem;">
                <div style="position: absolute; top: 0; bottom: 0; left: 1.5rem; width: 2px; background: #e9ecef;"></div>
                
                @forelse($caseNotes as $note)
                    <div class="mb-4" style="position: relative;">
                        <div style="position: absolute; left: -3rem; top: 0; width: 3rem; height: 3rem; border-radius: 50%; background: white; border: 2px solid var(--theme-color); display: flex; align-items: center; justify-content: center; color: var(--theme-color); font-size: 1.2rem; box-shadow: 0 2px 5px rgba(0,0,0,0.1); z-index: 1;">
                            <i class="bi bi-file-medical"></i>
                        </div>
                        <div class="card border-0 shadow-sm p-4" style="border-left: 4px solid var(--theme-color) !important;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $note->student->name }}</h5>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill px-3 py-1">
                                        <i class="bi bi-calendar-event me-1"></i> Session: {{ \Carbon\Carbon::parse($note->appointment->scheduled_at)->format('M d, Y') }}
                                    </span>
                                </div>
                                <span class="text-muted small"><i class="bi bi-clock me-1"></i> Logged {{ \Carbon\Carbon::parse($note->created_at)->diffForHumans() }}</span>
                            </div>
                            
                            <p class="text-muted small mb-3"><strong>Reason:</strong> {{ $note->appointment->reason_for_consultation }}</p>
                            
                            <div class="notes-box">
                                <div class="text-uppercase text-muted fw-bold mb-2" style="font-size: 0.7rem; letter-spacing: 1px;">Counselor Observation:</div>
                                {{ $note->session_notes }}
                            </div>
                            
                            <div class="mt-3 text-end">
                                <a href="/counselor/student/{{ $note->student->id }}" class="btn btn-sm btn-outline-dark fw-bold"><i class="bi bi-person-lines-fill"></i> View Full Profile</a>
                                <a href="/counselor/appointments/summary/{{ $note->appointment->id }}" target="_blank" class="btn btn-sm btn-outline-primary fw-bold ms-1"><i class="bi bi-printer"></i> Print Summary</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-journal-x fs-1 text-muted"></i>
                        </div>
                        <h5 class="fw-bold text-muted">No Case Notes Found</h5>
                        <p class="text-muted">You haven't completed any sessions with case notes yet.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Column: Quick Stats -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 mb-4" style="position: sticky; top: 20px;">
                <h5 class="fw-bold mb-4"><i class="bi bi-pie-chart-fill text-muted me-2"></i> Repository Stats</h5>
                
                <div class="d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3"><i class="bi bi-journal-check fs-4"></i></div>
                    <div><h4 class="fw-bold mb-0">{{ $caseNotes->count() }}</h4><p class="text-muted small mb-0 fw-semibold">Total Notes Written</p></div>
                </div>
                
                <div class="d-flex align-items-center mb-3 p-3 bg-light rounded-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 me-3"><i class="bi bi-people-fill fs-4"></i></div>
                    <div><h4 class="fw-bold mb-0">{{ $caseNotes->unique('student_user_id')->count() }}</h4><p class="text-muted small mb-0 fw-semibold">Unique Students</p></div>
                </div>

                <hr class="text-muted">

                <h6 class="fw-bold text-muted mb-3">Privacy Reminder</h6>
                <div class="alert alert-warning py-2 small mb-0 border-0 bg-warning bg-opacity-10 text-dark">
                    <i class="bi bi-shield-lock-fill text-warning me-2"></i> All notes are encrypted at rest. Access is strictly monitored and logged under RA 10173 (Data Privacy Act).
                </div>
            </div>
        </div>
    </div>
@endsection