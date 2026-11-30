<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - HAU Guidance</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root { --hau-maroon: #800000; --bg-light: #f4f6f9; --sidebar-width: 260px; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; }
        
        /* Sidebar */
        #sidebar-wrapper { min-height: 100vh; width: var(--sidebar-width); background-color: var(--hau-maroon); color: white; position: fixed; z-index: 1000; box-shadow: 2px 0 10px rgba(0,0,0,0.1); }
        .sidebar-heading { padding: 1.5rem 1.5rem; font-size: 1.25rem; font-weight: 700; border-bottom: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; gap: 10px; }
        .list-group-item { background-color: transparent; color: rgba(255,255,255,0.8); border: none; padding: 1rem 1.5rem; font-weight: 500; transition: all 0.2s; display: flex; align-items: center; gap: 12px; }
        .list-group-item:hover, .list-group-item.active { background-color: rgba(255,255,255,0.1); color: white; border-left: 4px solid white; }
        
        /* Main Content */
        #page-content-wrapper { width: 100%; margin-left: var(--sidebar-width); min-height: 100vh; }
        .top-navbar { background-color: white; padding: 1rem 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .avatar-circle { width: 40px; height: 40px; background-color: var(--hau-maroon); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; }

        /* Profile Header */
        .profile-header { background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 20px; margin-bottom: 2rem; }
        .profile-avatar-large { width: 80px; height: 80px; background-color: var(--hau-maroon); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: bold; border: 4px solid #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }

        /* Tabs & Forms */
        .nav-tabs { border-bottom: 2px solid #e9ecef; }
        .nav-tabs .nav-link { border: none; color: #6c757d; font-weight: 600; padding: 1rem 1.5rem; }
        .nav-tabs .nav-link.active { color: var(--hau-maroon); border-bottom: 3px solid var(--hau-maroon); background: transparent; }
        .form-control { border-radius: 8px; padding: 0.75rem 1rem; border: 1px solid #dee2e6; }
        .form-control:focus { border-color: var(--hau-maroon); box-shadow: 0 0 0 0.25rem rgba(128,0,0,0.1); }
        .btn-hau { background-color: var(--hau-maroon); color: white; font-weight: 600; padding: 0.75rem 1.5rem; border-radius: 8px; }
        .btn-hau:hover { background-color: #5a0000; color: white; }
    </style>
</head>
<body>

    <div id="wrapper">
        <!-- SIDEBAR -->
        <div id="sidebar-wrapper">
            <div class="sidebar-heading"><i class="bi bi-shield-check fs-3"></i> HAU Guidance</div>
            <div class="list-group list-group-flush mt-3">
                <a href="/student" class="list-group-item"><i class="bi bi-grid-1x2"></i> Dashboard</a>
                <a href="/appointments/create" class="list-group-item"><i class="bi bi-calendar-plus"></i> Book Appointment</a>
                <a href="/student/settings" class="list-group-item active"><i class="bi bi-gear"></i> Settings</a>
            </div>
            <div class="position-absolute bottom-0 w-100 p-3">
                <form method="POST" action="/logout" onsubmit="return confirm('Log out?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div id="page-content-wrapper">
            <div class="top-navbar">
                <h5 class="mb-0 fw-bold text-muted">My Account</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-bold">{{ Auth::user()->name }}</span>
                    <div class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                </div>
            </div>

            <div class="container-fluid px-4 py-5">
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Profile Header -->
                <div class="profile-header">
                    <div class="profile-avatar-large">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <h3 class="fw-bold mb-1">{{ Auth::user()->name }}</h3>
                        <p class="text-muted mb-2"><i class="bi bi-envelope me-2"></i> {{ Auth::user()->email }}</p>
                        <span class="badge bg-primary rounded-pill px-3 py-1">Student Account</span>
                    </div>
                </div>

                <!-- Settings Tabs -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white p-0 border-bottom">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile" type="button">
                                    <i class="bi bi-person me-2"></i>Profile Information
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#security" type="button">
                                    <i class="bi bi-shield-lock me-2"></i>Security & Password
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4 p-md-5">
                        <div class="tab-content">
                            
                            <!-- Profile Tab -->
                            <div class="tab-pane fade show active" id="profile">
                                <h5 class="fw-bold mb-4">Update Profile Details</h5>
                                <form method="POST" action="/settings/profile">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Full Name</label>
                                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">HAU Email Address</label>
                                            <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-hau shadow-sm">Save Changes</button>
                                    </div>
                                </form>
                            </div>

                            <!-- Security Tab -->
                            <div class="tab-pane fade" id="security">
                                <h5 class="fw-bold mb-4">Change Password</h5>
                                <form method="POST" action="/settings/password">
                                    @csrf
                                    <div class="row g-4">
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Current Password</label>
                                            <input type="password" name="current_password" class="form-control" required>
                                            @error('current_password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">New Password</label>
                                            <input type="password" name="password" class="form-control" required>
                                            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Confirm New Password</label>
                                            <input type="password" name="password_confirmation" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mt-4">
                                        <button type="submit" class="btn btn-hau shadow-sm">Update Password</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>