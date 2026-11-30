@extends('layouts.app')

@section('title', 'Book Appointment')
@section('theme-color', '#800000')
@section('page-title', 'Book a Session')
@section('role-title', 'Student')

@section('sidebar-links')
    <a href="/student" class="list-group-item {{ Request::is('student') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/appointments/create" class="list-group-item {{ Request::is('appointments/create') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
    <a href="/student/settings" class="list-group-item {{ Request::is('student/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="p-4 text-white text-center" style="background-color: var(--theme-color);">
                    <i class="bi bi-calendar2-heart fs-1 mb-2"></i>
                    <h3 class="fw-bold mb-1">Book a Counseling Session</h3>
                    <p class="mb-0 text-white-50">Your privacy is protected. All sessions are strictly confidential.</p>
                </div>
                
                <div class="card-body p-4 p-md-5 bg-white">
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 mb-4">
                            <ul class="mb-0 small">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/appointments">
                        @csrf
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Select Counselor</label>
                                <select name="counselor_user_id" class="form-select" required>
                                    <option value="">-- Choose a Counselor --</option>
                                    @foreach($counselors as $counselor)
                                        <option value="{{ $counselor->id }}" {{ old('counselor_user_id') == $counselor->id ? 'selected' : '' }}>{{ $counselor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Consultation Mode</label>
                                <select name="consultation_type" class="form-select" required>
                                    <option value="Face-to-face" {{ old('consultation_type') == 'Face-to-face' ? 'selected' : '' }}>Face-to-face (At the Guidance Office)</option>
                                    <option value="Online" {{ old('consultation_type') == 'Online' ? 'selected' : '' }}>Online (Via Microsoft Teams)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Preferred Date & Time</label>
                                <input type="datetime-local" name="scheduled_at" class="form-control" required value="{{ old('scheduled_at') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">General Type of Concern</label>
                                <select name="concern_type" class="form-select" required>
                                    <option value="">-- Select a Category --</option>
                                    <option value="Academic" {{ old('concern_type') == 'Academic' ? 'selected' : '' }}>Academic (Grades, Subjects, Teachers)</option>
                                    <option value="Personal/Emotional" {{ old('concern_type') == 'Personal/Emotional' ? 'selected' : '' }}>Personal / Emotional Well-being</option>
                                    <option value="Family" {{ old('concern_type') == 'Family' ? 'selected' : '' }}>Family / Home Life</option>
                                    <option value="Financial" {{ old('concern_type') == 'Financial' ? 'selected' : '' }}>Financial Concerns</option>
                                    <option value="Career" {{ old('concern_type') == 'Career' ? 'selected' : '' }}>Career Planning / Internship</option>
                                    <option value="Other" {{ old('concern_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Briefly describe your reason for consultation</label>
                            <textarea name="reason_for_consultation" class="form-control" rows="4" required placeholder="Please describe how we can help you...">{{ old('reason_for_consultation') }}</textarea>
                        </div>

                        <!-- Urgent / Crisis Flag -->
                        <div class="alert alert-danger bg-danger bg-opacity-10 border-danger mb-5">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_urgent" value="1" id="isUrgent" {{ old('is_urgent') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-danger" for="isUrgent">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Request for Immediate Assistance (Crisis)
                                </label>
                            </div>
                            <div class="text-muted small mt-2 ms-4 ps-1">
                                Please only select this if you are currently experiencing a crisis. Misuse of this flag may result in account suspension.
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 shadow py-3">
                            <i class="bi bi-send-fill me-2"></i> Submit Appointment Request
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection