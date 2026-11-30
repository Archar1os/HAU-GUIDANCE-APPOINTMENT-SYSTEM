<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - HAU Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-hau { background-color: #800000; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-hau">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-shield-check"></i> HAU Guidance Portal</a>
            <div class="ms-auto d-flex align-items-center">
                <span class="text-white me-3"><i class="bi bi-person-circle"></i> {{ Auth::user()->name }}</span>
                <!-- Logout Form -->
                <form method="POST" action="/logout" onsubmit="return confirm('Are you sure you want to log out?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card shadow-sm border-0 p-5">
                    <h2 class="fw-bold mb-3">Welcome, {{ Auth::user()->name }}!</h2>
                    <p class="text-muted mb-4">This is your personal dashboard. From here, you can book a new counseling session and track your appointment status.</p>
                    
                    <div class="d-flex justify-content-center gap-3">
                        <!-- We will link this to the booking form next -->
                        <a href="/appointments/create" class="btn btn-lg text-white px-4" style="background-color: #800000;">
                            <i class="bi bi-calendar-plus"></i> Book New Appointment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>