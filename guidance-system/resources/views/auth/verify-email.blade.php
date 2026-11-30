<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - HAU Guidance Portal</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --hau-maroon: #6a0000;
            --hau-maroon-light: #800000;
            --hau-gold: #D4AF37;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(135deg, rgba(248, 249, 250, 0.9) 0%, rgba(230, 230, 230, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }

        h3, .serif-font { font-family: 'Playfair Display', serif; }

        .verify-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            padding: 4rem 3rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
            border-top: 6px solid var(--hau-maroon);
            animation: slideUp 0.6s ease-out;
        }

        .icon-wrapper {
            width: 90px;
            height: 90px;
            background: rgba(106, 0, 0, 0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            border: 2px dashed rgba(106, 0, 0, 0.2);
        }

        .icon-wrapper i {
            font-size: 2.5rem;
            color: var(--hau-maroon);
        }

        .btn-hau {
            background-color: var(--hau-maroon);
            color: white;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s;
            border: 2px solid var(--hau-maroon);
        }

        .btn-hau:hover {
            background-color: var(--hau-maroon-light);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(106, 0, 0, 0.2);
        }

        .btn-outline-custom {
            color: #6c757d;
            border: 2px solid #dee2e6;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-outline-custom:hover {
            background-color: #f8f9fa;
            color: #333;
        }

        .alert-success-custom {
            background-color: #d1e7dd;
            color: #0f5132;
            border: none;
            border-left: 4px solid #198754;
            border-radius: 8px;
            font-size: 0.9rem;
            text-align: left;
        }

        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="verify-card">
        <div class="icon-wrapper">
            <i class="bi bi-envelope-paper-fill"></i>
        </div>

        <h3 class="fw-bold mb-3">Verify Your Email</h3>
        
        <p class="text-muted mb-4">
            Thank you for registering! Before you can access the HAU Guidance Portal, please verify your email address by clicking the link we just sent to your inbox.
        </p>

        <!-- Resend Success Message -->
        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-success-custom alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                A new verification link has been sent to your email address.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="d-flex flex-column gap-3 mt-4">
            <!-- Resend Form -->
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" class="btn btn-hau w-100">
                    <i class="bi bi-arrow-clockwise me-2"></i> Resend Verification Email
                </button>
            </form>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-custom w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Log Out
                </button>
            </form>
        </div>
        
        <p class="text-muted small mt-4 mb-0">
            <i class="bi bi-info-circle me-1"></i> If you don't see the email, please check your Spam or Junk folder.
        </p>
    </div>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>