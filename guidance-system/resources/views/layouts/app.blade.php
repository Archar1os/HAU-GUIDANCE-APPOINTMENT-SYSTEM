<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HAU Guidance System')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root { 
            --bg-light: #f3f7f6; 
            --sidebar-width: 270px; 
            --text-main: #1a202c;
        }
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-light); 
            color: var(--text-main);
            font-size: 1.05rem;
            overflow-x: hidden; 
        }
        h1, h2, h3, h4, h5, .serif-font { 
            font-family: 'Playfair Display', serif; 
            color: #1a202c;
        }
        
        #wrapper { display: flex; width: 100%; }
        
        /* Sidebar */
        #sidebar-wrapper { 
            min-height: 100vh; 
            width: var(--sidebar-width); 
            background-color: var(--theme-color); 
            color: white; 
            position: fixed; 
            z-index: 1000; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.05); 
            transition: margin-left 0.3s ease; 
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
        }
        .sidebar-heading { 
            padding: 1.8rem 1.5rem; 
            font-size: 1.25rem; 
            font-weight: 700; 
            border-bottom: 1px solid rgba(255,255,255,0.1); 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            font-family: 'Playfair Display', serif; 
            color: white;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .sidebar-heading:hover { color: white; opacity: 0.85; }
        
        .list-group-item { background-color: transparent; color: rgba(255,255,255,0.85); border: none; padding: 1rem 1.5rem; margin: 0.3rem 1rem; border-radius: 12px; font-weight: 600; font-size: 1.05rem; transition: all 0.3s ease; display: flex; align-items: center; gap: 12px; }
        .list-group-item:hover, .list-group-item.active { background-color: rgba(255,255,255,0.15); color: white; border-left: none; transform: translateX(5px); }
        .list-group-item i { font-size: 1.3rem; }

        /* Main Content */
        #page-content-wrapper { width: 100%; margin-left: var(--sidebar-width); min-height: 100vh; transition: all 0.3s; }
        .top-navbar { background-color: transparent; padding: 1.5rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .user-profile { display: flex; align-items: center; gap: 12px; font-weight: 600; background: white; padding: 0.5rem 1.2rem; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); }
        .avatar-circle { width: 45px; height: 45px; background-color: var(--theme-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.1rem; }

        /* Cards & Stats */
        .stat-card { border: none; border-radius: 20px; background: white; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04); transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 15px 35px -5px rgba(0,0,0,0.08); }
        .stat-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.8rem; }
        .profile-header { background: white; border-radius: 20px; padding: 2.5rem; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04); display: flex; align-items: center; gap: 25px; margin-bottom: 2rem; }
        .profile-avatar-large { width: 100px; height: 100px; background-color: var(--theme-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.8rem; font-weight: bold; border: 5px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }

        /* Tabs & Tables */
        .nav-tabs { border-bottom: none; gap: 10px; }
        .nav-tabs .nav-link { border: none; color: #4a5568; font-weight: 600; font-size: 1rem; padding: 0.9rem 1.8rem; border-radius: 12px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.02); transition: all 0.2s; }
        .nav-tabs .nav-link:hover { color: var(--theme-color); background: #f8fafc; }
        .nav-tabs .nav-link.active { color: white; background: var(--theme-color); box-shadow: 0 5px 15px -3px rgba(46,125,50,0.3); }
        
        .table-container { background: white; border-radius: 20px; padding: 1.5rem; box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04); }
        .table { margin-bottom: 0; }
        .table thead th { background-color: transparent; color: #718096; font-weight: 700; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; border-bottom: 2px solid #edf2f7; padding: 1.2rem 1rem; }
        .table tbody td { padding: 1.2rem 1rem; vertical-align: middle; border-bottom: 1px solid #edf2f7; font-size: 1rem; }
        
        .student-avatar { width: 45px; height: 45px; background-color: #edf2f7; color: #4a5568; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1rem; margin-right: 12px; }
        .student-link { text-decoration: none; color: inherit; display: inline-flex; align-items: center; transition: all 0.2s; }
        .student-link:hover { color: var(--theme-color); }
        
        .notes-box { background-color: #f7fafc; border-left: 4px solid var(--theme-color); padding: 1.5rem; border-radius: 8px; font-family: monospace; white-space: pre-wrap; color: #2d3748; font-size: 0.95rem; }

        /* Forms & Buttons */
        .form-control, .form-select { border-radius: 12px; padding: 0.9rem 1.2rem; border: 1px solid #cbd5e0; background-color: #f8fafc; font-weight: 500; font-size: 1rem; }
        .form-control:focus, .form-select:focus { border-color: var(--theme-color); background-color: white; box-shadow: 0 0 0 4px rgba(46,125,50,0.1); }
        .form-label { font-weight: 600; color: #2d3748; font-size: 0.95rem; }
        
        .btn { font-size: 1rem; padding: 0.6rem 1.2rem; border-radius: 10px; font-weight: 600; }
        .btn-primary-custom { background-color: var(--theme-color); color: white; padding: 0.8rem 1.8rem; transition: all 0.3s; }
        .btn-primary-custom:hover { filter: brightness(1.1); transform: translateY(-2px); color: white; box-shadow: 0 5px 15px -3px rgba(46,125,50,0.3); }
        .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.9rem; }

        /* Badges */
        .badge-soft-warning { background-color: #fefcbf; color: #975a16; border: none; padding: 0.5rem 0.8rem; }
        .badge-soft-success { background-color: #c6f6d5; color: #22543d; border: none; padding: 0.5rem 0.8rem; }
        .badge-soft-primary { background-color: #bee3f8; color: #2a4365; border: none; padding: 0.5rem 0.8rem; }
        .badge-soft-danger { background-color: #fed7d7; color: #742a2a; border: none; padding: 0.5rem 0.8rem; }

        /* Mobile Sidebar Toggle */
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        .btn-toggle-sidebar { background: white; border: none; font-size: 1.5rem; color: var(--theme-color); margin-right: 15px; padding: 0.6rem 1rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: calc(-1 * var(--sidebar-width)); border-radius: 0; }
            #page-content-wrapper { margin-left: 0; }
            #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
            #wrapper.toggled #page-content-wrapper { margin-left: var(--sidebar-width); }
            .profile-header { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body style="--theme-color: @yield('theme-color', '#800000');">

    <div id="wrapper">
        <!-- SIDEBAR -->
        <div id="sidebar-wrapper">
            <!-- CLICKABLE LOGO TO GO BACK TO HOME PAGE -->
            <a href="/" class="sidebar-heading">
                <i class="bi bi-shield-check fs-3"></i> HAU Guidance
            </a>
            
            <div class="list-group list-group-flush mt-3">
                @yield('sidebar-links')
            </div>
            
            <div class="position-absolute bottom-0 w-100 p-3">
                <form method="POST" action="/logout" onsubmit="return confirm('Log out?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2" style="border-radius: 12px; font-weight: 600; padding: 0.8rem;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div id="page-content-wrapper">
            <div class="top-navbar">
                <div class="d-flex align-items-center">
                    <button class="btn-toggle-sidebar d-md-none" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-muted" style="font-family: 'Playfair Display', serif;">@yield('page-title', 'Dashboard')</h5>
                </div>
                
                <div class="user-profile">
                    <div class="text-end d-none d-md-block">
                        <div class="fw-bold" style="font-size: 0.95rem;">{{ Auth::user()->name }}</div>
                        <div class="text-muted small text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;">@yield('role-title', 'User')</div>
                    </div>
                    <div class="avatar-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                </div>
            </div>

            <div class="container-fluid px-4 py-2">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 15px; font-size: 1.05rem;" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {!! session('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('menu-toggle').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('wrapper').classList.toggle('toggled');
        });
    </script>
</body>
</html>