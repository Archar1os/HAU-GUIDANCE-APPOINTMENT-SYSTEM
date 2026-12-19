@extends('layouts.app')

@section('title', 'Book Appointment')
@section('theme-color', '#800000') <!-- HAU Maroon Theme -->
@section('page-title', 'Book a Session')
@section('role-title', 'Student')

@section('sidebar-links')
    <a href="/student" class="list-group-item {{ Request::is('student') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a>
    <a href="/appointments/create" class="list-group-item {{ Request::is('appointments/create') ? 'active' : '' }}"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
    <a href="/student/settings" class="list-group-item {{ Request::is('student/settings') ? 'active' : '' }}"><i class="bi bi-gear"></i> Settings</a>
@endsection

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-lg-9 col-xl-8">
            
            <!-- Friendly Page Header -->
            <div class="text-center mb-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-white shadow-sm rounded-circle mb-3" style="width: 80px; height: 80px;">
                    <i class="bi bi-heart-pulse fs-1" style="color: var(--theme-color);"></i>
                </div>
                <h2 class="fw-bold mb-2" style="font-family: 'Playfair Display', serif;">Request a Counseling Session</h2>
                <p class="text-muted" style="font-size: 1.1rem; max-width: 600px; margin: 0 auto;">
                    Taking the first step is brave. Fill out this form, and a counselor will review your request. Everything you share here is strictly confidential.
                </p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 p-md-5 bg-white">
                    
                    @if($errors->any())
                        <div class="alert alert-danger rounded-3 mb-4 border-0">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                                <strong class="fs-6">Please correct the following:</strong>
                            </div>
                            <ul class="mb-0 small ms-4">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="/appointments">
                        @csrf
                        
                        <!-- SECTION 1: The Concern -->
                        <div class="mb-5">
                            <h6 class="text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 1px; font-size: 0.8rem;">
                                <span class="badge bg-dark rounded-circle me-2">1</span> What would you like to talk about?
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">General Topic <span class="text-danger">*</span></label>
                                    <select name="concern_type" class="form-select form-select-lg" required>
                                        <option value="" disabled {{ old('concern_type') ? '' : 'selected' }}>-- Select a Category --</option>
                                        <option value="Academic" {{ old('concern_type') == 'Academic' ? 'selected' : '' }}>Academic (Grades, Subjects, Teachers)</option>
                                        <option value="Personal/Emotional" {{ old('concern_type') == 'Personal/Emotional' ? 'selected' : '' }}>Personal / Emotional Well-being</option>
                                        <option value="Family" {{ old('concern_type') == 'Family' ? 'selected' : '' }}>Family / Home Life</option>
                                        <option value="Financial" {{ old('concern_type') == 'Financial' ? 'selected' : '' }}>Financial Concerns</option>
                                        <option value="Career" {{ old('concern_type') == 'Career' ? 'selected' : '' }}>Career Planning / Internship</option>
                                        <option value="Other" {{ old('concern_type') == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Preferred Department / Service</label>
                                    <select name="department" class="form-select form-select-lg" required>
                                        <option value="" disabled {{ old('department') ? '' : 'selected' }}>-- Select Department --</option>
                                        <option value="CCJEF" {{ old('department') == 'CCJEF' ? 'selected' : '' }}>Criminal Justice Education</option>
                                        <option value="SAS" {{ old('department') == 'SAS' ? 'selected' : '' }}>Arts and Sciences</option>
                                        <option value="SBA" {{ old('department') == 'SBA' ? 'selected' : '' }}>Business Administration</option>
                                        <option value="SEA" {{ old('department') == 'SEA' ? 'selected' : '' }}>Engineering and Architecture</option>
                                        <option value="SED" {{ old('department') == 'SED' ? 'selected' : '' }}>Education</option>
                                        <option value="SHTM" {{ old('department') == 'SHTM' ? 'selected' : '' }}>Hospitality and Tourism Management</option>
                                        <option value="SOC" {{ old('department') == 'SOC' ? 'selected' : '' }}>Computing</option>
                                        <option value="SNAMS" {{ old('department') == 'SNAMS' ? 'selected' : '' }}>Nursing and Medical Sciences</option>
                                        <option value="SHS" {{ old('department') == 'SHS' ? 'selected' : '' }}>Senior High School</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark">Briefly describe your reason for consultation <span class="text-danger">*</span></label>
                                    <textarea name="reason_for_consultation" class="form-control form-control-lg" rows="4" required placeholder="You don't have to share everything right now. A short note helps the counselor prepare for your session.">{{ old('reason_for_consultation') }}</textarea>
                                    <div class="form-text mt-1"><i class="bi bi-lock-fill me-1"></i>This text is encrypted and strictly confidential.</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 border-light">

                        <!-- SECTION 2: The Schedule -->
                        <div class="mb-5">
                            <h6 class="text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 1px; font-size: 0.8rem;">
                                <span class="badge bg-dark rounded-circle me-2">2</span> How and when would you like to meet?
                            </h6>
                            
                            <div class="row g-4 mb-4">
                                <!-- Consultation Mode -->
                                <div class="col-12">
                                    <label class="form-label fw-bold text-dark d-block mb-3">Consultation Mode <span class="text-danger">*</span></label>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="consultation_type" id="mode_f2f" value="Face-to-face" required {{ old('consultation_type') == 'Face-to-face' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-secondary w-100 p-3 text-start d-flex align-items-center gap-3" for="mode_f2f" style="border-radius: 12px; border-width: 2px;">
                                                <i class="bi bi-building fs-2 text-success"></i>
                                                <div>
                                                    <div class="fw-bold text-dark">Face-to-Face</div>
                                                    <div class="small text-muted">Meet at the Guidance Office</div>
                                                </div>
                                            </label>
                                        </div>
                                        <div class="col-md-6">
                                            <input type="radio" class="btn-check" name="consultation_type" id="mode_online" value="Online" required {{ old('consultation_type') == 'Online' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-secondary w-100 p-3 text-start d-flex align-items-center gap-3" for="mode_online" style="border-radius: 12px; border-width: 2px;">
                                                <i class="bi bi-camera-video fs-2 text-primary"></i>
                                                <div>
                                                    <div class="fw-bold text-dark">Online</div>
                                                    <div class="small text-muted">Via Microsoft Teams</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Counselor -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Select a Counselor <span class="text-danger">*</span></label>
                                    <select name="counselor_user_id" class="form-select form-select-lg" required>
                                        <option value="">-- Choose a Counselor --</option>
                                        @foreach($counselors as $counselor)
                                            <option value="{{ $counselor->id }}" {{ old('counselor_user_id') == $counselor->id ? 'selected' : '' }}>{{ $counselor->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Date & Time -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Preferred Date & Time <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="scheduled_at" class="form-control form-control-lg" required value="{{ old('scheduled_at') }}">
                                    <div class="form-text mt-1"><i class="bi bi-clock me-1"></i>Subject to counselor availability. The system prevents double-booking.</div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-5 border-light">

                        <!-- SECTION 3: Contact & Crisis -->
                        <div class="mb-5">
                            <h6 class="text-uppercase fw-bold text-muted mb-3" style="letter-spacing: 1px; font-size: 0.8rem;">
                                <span class="badge bg-dark rounded-circle me-2">3</span> Contact & Urgency
                            </h6>
                            
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-dark">Mobile Number (for SMS reminders)</label>
                                    <input type="text" name="mobile_number" class="form-control form-control-lg" placeholder="09XXXXXXXXX" value="{{ old('mobile_number') }}">
                                    <div class="form-text mt-1">Optional. Used only for appointment reminders.</div>
                                </div>
                                
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="alert bg-warning bg-opacity-10 border-warning border-opacity-50 rounded-4 p-3 w-100 mb-0">
                                        <div class="form-check">
                                            <input class="form-check-input border-warning" type="checkbox" name="is_urgent" value="1" id="isUrgent" {{ old('is_urgent') ? 'checked' : '' }}>
                                            <label class="form-check-label fw-bold text-dark" for="isUrgent">
                                                <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i> Mark as Urgent (Crisis)
                                            </label>
                                        </div>
                                        <div class="text-muted small mt-1 ms-4 ps-1">
                                            Check only if you need immediate assistance.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button type="submit" class="btn text-white w-100 shadow-lg py-3 fw-bold" style="background-color: var(--theme-color); border-radius: 12px; font-size: 1.2rem;">
                            <i class="bi bi-send-fill me-2"></i> Submit Confidential Request
                        </button>
                        
                        <p class="text-center text-muted small mt-3 mb-0">
                            By submitting, you agree to the processing of this request under the HAU Data Privacy Policy.
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Custom CSS to make the radio buttons look like cards */
        .btn-check:checked + .btn-outline-secondary {
            background-color: rgba(128, 0, 0, 0.05);
            border-color: var(--theme-color);
            box-shadow: 0 0 0 0.25rem rgba(128, 0, 0, 0.1);
        }
        .btn-check:checked + .btn-outline-secondary i {
            color: var(--theme-color) !important;
        }
    </style>
@endsection