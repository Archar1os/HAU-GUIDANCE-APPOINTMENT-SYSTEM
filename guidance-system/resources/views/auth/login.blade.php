<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HAU Guidance Portal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --hau-maroon: #6a0000;
            --hau-maroon-light: #800000;
            --hau-gold: #D4AF37;
            --bg-subtle: #f8f9fa;
        }

        body { font-family: 'Inter', sans-serif; background-color: var(--bg-subtle); height: 100vh; margin: 0; overflow: hidden; }
        h1, h2, h3, .serif-font { font-family: 'Playfair Display', serif; }

        .auth-wrapper { display: flex; height: 100vh; }

        /* --- LEFT SIDE: BRANDING --- */
        .auth-left {
            flex: 1.1;
            background: linear-gradient(135deg, rgba(40, 0, 0, 0.9) 0%, rgba(106, 0, 0, 0.8) 100%), 
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 5rem;
            color: white;
            position: relative;
        }

        .auth-left-content { max-width: 500px; z-index: 2; animation: fadeIn 1s ease-out; }
        .auth-left h1 { font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; text-shadow: 0 4px 15px rgba(0,0,0,0.4); line-height: 1.1; }
        .auth-left p { font-size: 1.15rem; opacity: 0.9; font-weight: 300; line-height: 1.7; }
        
        .brand-badge {
            display: inline-flex; align-items: center; background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); padding: 0.6rem 1.2rem;
            border-radius: 50px; font-weight: 600; letter-spacing: 1.5px; font-size: 0.85rem;
            margin-bottom: 2rem; backdrop-filter: blur(10px); text-transform: uppercase;
        }

        .quote-box { border-left: 3px solid var(--hau-gold); padding-left: 1.2rem; margin-top: 3rem; font-style: italic; opacity: 0.9; font-size: 1.1rem; }

        /* --- RIGHT SIDE: FORM --- */
        .auth-right { flex: 1; display: flex; align-items: center; justify-content: center; background-color: #ffffff; position: relative; }
        .auth-form-container { width: 100%; max-width: 440px; padding: 2rem; animation: slideUp 0.8s ease-out; }

        /* BACK BUTTON */
        .back-home {
            display: inline-flex; align-items: center; color: #6c757d; text-decoration: none;
            font-weight: 600; font-size: 0.9rem; margin-bottom: 2.5rem; transition: all 0.3s ease;
        }
        .back-home:hover { color: var(--hau-maroon); transform: translateX(-4px); }

        .auth-logo { font-family: 'Playfair Display', serif; color: var(--hau-maroon); font-size: 2rem; font-weight: 800; display: flex; align-items: center; margin-bottom: 1rem; text-decoration: none; }

        .form-label { font-weight: 600; font-size: 0.8rem; color: #4a5568; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }

        /* INPUT FIELDS */
        .input-group { border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transition: all 0.3s ease; background: #fff; }
        .input-group:focus-within { box-shadow: 0 4px 20px rgba(106, 0, 0, 0.08); transform: translateY(-1px); }

        .input-group-text { background-color: #fff; border: 2px solid #e2e8f0; border-right: none; border-radius: 12px 0 0 12px; color: #a0aec0; transition: all 0.3s ease; padding-left: 1.2rem; padding-right: 1rem; }
        .input-group:focus-within .input-group-text { border-color: var(--hau-maroon); color: var(--hau-maroon); }

        .form-control { border: 2px solid #e2e8f0; border-left: none; border-radius: 0 12px 12px 0; padding: 0.9rem 1rem 0.9rem 0; font-size: 1rem; transition: all 0.3s ease; font-weight: 500; }
        .form-control:focus { border-color: var(--hau-maroon); box-shadow: none; }
        .form-control.is-invalid { border-color: #dc3545; }
        .input-group:has(.is-invalid) .input-group-text { border-color: #dc3545; color: #dc3545; }
        .form-control::placeholder { font-weight: 400; color: #cbd5e0; }

        .toggle-password { cursor: pointer; position: absolute; right: 15px; top: 50%; transform: translateY(-50%); z-index: 10; color: #a0aec0; transition: color 0.2s; padding: 5px; }
        .toggle-password:hover { color: var(--hau-maroon); }

        .btn-hau { background-color: var(--hau-maroon); color: white; font-weight: 600; padding: 1rem; border-radius: 12px; transition: all 0.3s; border: 2px solid var(--hau-maroon); font-size: 1.05rem; }
        .btn-hau:hover { background-color: var(--hau-maroon-light); color: white; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(106, 0, 0, 0.25); }
        
        .auth-link { color: var(--hau-maroon); text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .auth-link:hover { color: var(--hau-gold); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 992px) {
            .auth-wrapper { flex-direction: column; height: auto; overflow: auto; }
            body { overflow: auto; }
            .auth-left { padding: 3rem 1.5rem; min-height: 40vh; flex: none; }
            .auth-left h1 { font-size: 2.5rem; }
            .auth-right { padding: 3rem 1rem; flex: none; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- LEFT SIDE -->
        <div class="auth-left">
            <div class="auth-left-content">
                <div class="brand-badge text-white">
                    <i class="bi bi-shield-check me-2 text-gold"></i> HAU GUIDANCE PORTAL
                </div>
                <h1>Welcome Back, Angelite.</h1>
                <p>Log in to manage your counseling appointments, access secure meeting links, and connect with the Guidance and Counseling Office.</p>
                
                <div class="quote-box">
                    <p class="mb-0">"Your mental health is a priority. Your happiness is an essential. Your self-care is a necessity."</p>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="auth-right">
            <div class="auth-form-container">
                
                <a href="/" class="back-home">
                    <i class="bi bi-arrow-left me-2"></i> Back to Home
                </a>

                <a href="/" class="auth-logo">
                    <i class="bi bi-shield-check me-2"></i> HAU Guidance
                </a>

                <h3 class="fw-bold mb-1">Sign In</h3>
                <p class="text-muted small mb-4">Please enter your credentials to access your account.</p>

                <form method="POST" action="/login">
                    @csrf
                    
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="student@student.hau.edu.ph" value="{{ old('email') }}" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="password" class="form-label mb-0">Password</label>
                        </div>
                        <div class="input-group position-relative">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                            <i class="bi bi-eye-slash toggle-password" id="toggleIcon" onclick="togglePassword('password', 'toggleIcon')"></i>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">
                                Remember me on this device
                            </label>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-hau w-100 mb-4 d-flex justify-content-center align-items-center">
                        Log In <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                    <!-- Register Link -->
                    <div class="text-center small text-muted">
                        Don't have an account yet? 
                        <a href="/register" class="auth-link ms-1">Register here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>
</html>