<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\CounselorController;
use App\Http\Controllers\HeadController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () { return view('welcome'); });

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verification Routes
Route::get('/email/verify', function () { 
    return view('auth.verify-email'); 
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
    ->middleware(['auth', 'signed'])
    ->name('verification.verify');

Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// ============================================================
// PROTECTED ROUTES (Login + Verified + Role check)
// ============================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // --- Universal Settings (Student, Head, Admin only) ---
    Route::middleware('role:student,head,admin')->group(function () {
        Route::post('/settings/profile', [ProfileController::class, 'updateProfile']);
        Route::post('/settings/password', [ProfileController::class, 'updatePassword']);
    });

    // --- Student Routes ---
    Route::middleware('role:student')->group(function () {
        Route::get('/student', [AppointmentController::class, 'studentDashboard']);
        Route::get('/student/settings', [ProfileController::class, 'studentSettings']);
        Route::get('/appointments/create', [AppointmentController::class, 'create']);
        Route::post('/appointments', [AppointmentController::class, 'store']);
        Route::post('/student/appointments/cancel/{id}', [CounselorController::class, 'cancel']);
    });

    // --- Counselor Routes ---
    Route::middleware('role:counselor')->group(function () {
        Route::get('/counselor', [CounselorController::class, 'index']);
        Route::get('/counselor/case-notes', [CounselorController::class, 'caseNotes']);
        Route::get('/counselor/settings', [CounselorController::class, 'settings']);
        Route::post('/counselor/settings/profile', [CounselorController::class, 'updateProfile']);
        Route::post('/counselor/settings/password', [CounselorController::class, 'updatePassword']);
        Route::post('/counselor/approve/{id}', [CounselorController::class, 'approve']);
        Route::post('/counselor/cancel/{id}', [CounselorController::class, 'cancel']);
        Route::post('/counselor/reschedule/{id}', [CounselorController::class, 'reschedule']);
        Route::post('/counselor/complete/{id}', [CounselorController::class, 'complete']);
        Route::post('/counselor/followup/{id}', [CounselorController::class, 'followUp']);
        Route::get('/counselor/student/{id}', [CounselorController::class, 'studentProfile']);
        Route::get('/counselor/appointments/summary/{id}', [CounselorController::class, 'caseSummary']);

        // Follow-ups Management (FR-16)
        Route::get('/counselor/follow-ups', [CounselorController::class, 'followUps']);
        Route::post('/counselor/follow-ups/{id}/complete', [CounselorController::class, 'completeFollowUp']);
        Route::post('/counselor/follow-ups/{id}/missed', [CounselorController::class, 'missFollowUp']);
        Route::post('/counselor/follow-ups/{id}/cancel', [CounselorController::class, 'cancelFollowUp']);
    });

    // --- Head of Guidance Routes ---
    Route::middleware('role:head')->group(function () {
        Route::get('/head', [HeadController::class, 'index']);
        Route::get('/head/settings', [ProfileController::class, 'headSettings']);

        Route::get('/head/counselors', [HeadController::class, 'counselors']);
        
        // NEW: Route to create a counselor account
        Route::post('/head/create-counselor', [HeadController::class, 'createCounselor']); 
        
        Route::post('/head/counselors/assign', [HeadController::class, 'assignCounselor']);
        Route::post('/head/counselors/reassign/{user}', [HeadController::class, 'reassignCounselor']);

        Route::get('/head/appointments', [HeadController::class, 'appointments']);
        Route::get('/head/reports', [HeadController::class, 'reports']);
        Route::get('/head/audit-log', [HeadController::class, 'auditLog']);
        Route::get('/head/notifications', [HeadController::class, 'notifications']);
    });

    // --- IT Admin Routes ---
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index']);
        Route::get('/admin/settings', [ProfileController::class, 'adminSettings']);
        Route::post('/admin/create-staff', [AdminController::class, 'createStaff']);
        Route::post('/admin/toggle-status/{id}', [AdminController::class, 'toggleStatus']);
    });
});