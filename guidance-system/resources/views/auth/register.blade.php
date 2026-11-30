<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - HAU Guidance Portal</title>
    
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
            margin: 0;
        }

        h1, h2, h3, .serif-font { font-family: 'Playfair Display', serif; }

        .register-wrapper { display: flex; min-height: 100vh; }

        /* LEFT SIDE */
        .register-left {
            flex: 1;
            background: linear-gradient(135deg, rgba(40, 0, 0, 0.9) 0%, rgba(106, 0, 0, 0.8) 100%), 
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 4rem;
            color: white;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .register-left-content { max-width: 500px; z-index: 2; animation: fadeIn 1s ease-out; }
        .register-left h1 { font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3); line-height: 1.1; }
        .register-left p { font-size: 1.1rem; opacity: 0.9; font-weight: 300; line-height: 1.6; }
        
        .brand-badge {
            display: inline-flex; align-items: center; background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2); padding: 0.5rem 1rem;
            border-radius: 50px; font-weight: 600; letter-spacing: 1px;
            margin-bottom: 2rem; backdrop-filter: blur(10px);
        }

        /* RIGHT SIDE */
        .register-right {
            flex: 1.1;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #ffffff;
            padding: 3rem 2rem;
        }

        .register-form-container {
            width: 100%;
            max-width: 480px;
            animation: slideUp 0.8s ease-out;
        }

        .register-logo {
            font-family: 'Playfair Display', serif; color: var(--hau-maroon);
            font-size: 1.8rem; font-weight: 800; display: flex;
            align-items: center; margin-bottom: 2rem; text-decoration: none;
        }

        .form-label { font-weight: 600; font-size: 0.85rem; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }

        .input-group { border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transition: all 0.3s ease; }
        .input-group:focus-within { box-shadow: 0 4px 15px rgba(106, 0, 0, 0.1); }

        .input-group-text {
            background-color: #f8f9fa; border: 2px solid #e9ecef; border-right: none;
            border-radius: 12px 0 0 12px; color: #adb5bd; transition: all 0.3s ease;
        }
        .input-group:focus-within .input-group-text { border-color: var(--hau-maroon); color: var(--hau-maroon); background-color: #fff; }

        .form-control {
            border: 2px solid #e9ecef; border-left: none; border-radius: 0 12px 12px 0;
            padding: 0.8rem 1rem; font-size: 1rem; transition: all 0.3s ease;
        }
        .form-control:focus { border-color: var(--hau-maroon); box-shadow: none; }
        .form-control.is-invalid { border-color: #dc3545; }
        .input-group:has(.is-invalid) .input-group-text { border-color: #dc3545; color: #dc3545; }

        .toggle-password {
            cursor: pointer; position: absolute; right: 15px; top: 50%;
            transform: translateY(-50%); z-index: 10; color: #adb5bd; transition: color 0.2s;
        }
        .toggle-password:hover { color: var(--hau-maroon); }

        .btn-hau {
            background-color: var(--hau-maroon); color: white; font-weight: 600;
            padding: 0.9rem; border-radius: 12px; transition: all 0.3s; border: 2px solid var(--hau-maroon);
        }
        .btn-hau:hover { background-color: var(--hau-maroon-light); color: white; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(106, 0, 0, 0.2); }
        .auth-link { color: var(--hau-maroon); text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .auth-link:hover { color: var(--hau-gold); }

        /* Password Strength Meter */
        .password-strength { height: 4px; border-radius: 2px; transition: all 0.3s ease; background: #e9ecef; margin-top: 8px; display: flex; gap: 4px; }
        .strength-segment { flex: 1; border-radius: 2px; background: #e9ecef; transition: background 0.3s; }
        .strength-text { font-size: 0.75rem; margin-top: 5px; font-weight: 600; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 992px) {
            .register-wrapper { flex-direction: column; }
            .register-left { padding: 3rem 1.5rem; min-height: 40vh; position: relative; height: auto; }
            .register-left h1 { font-size: 2.5rem; }
            .register-right { padding: 3rem 1rem; }
        }
    </style>
</head>
<body>

    <div class="register-wrapper">
        <!-- LEFT SIDE -->
        <div class="register-left">
            <div class="register-left-content">
                <div class="brand-badge text-white">
                    <i class="bi bi-person-plus-fill me-2"></i> NEW STUDENT REGISTRATION
                </div>
                <h1>Join the Portal.</h1>
                <p>Create your secure account to easily book appointments, communicate with counselors, and access university guidance resources.</p>
                
                <div class="mt-5 d-flex align-items-center gap-3 opacity-75">
                    <i class="bi bi-envelope-check-fill fs-4" style="color: var(--hau-gold) !important;"></i>
                    <div class="small text-light">
                        You must use your official <strong class="text-white">@student.hau.edu.ph</strong> email to register.
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="register-right">
            <div class="register-form-container">
                
                <a href="/" class="register-logo">
                    <i class="bi bi-shield-check me-2"></i> HAU Guidance
                </a>

                <h3 class="fw-bold mb-1">Create an Account</h3>
                <p class="text-muted small mb-4">Fill in your details below to get started.</p>

                <form method="POST" action="/register">
                    @csrf
                    
                    <div class="row g-3 mb-3">
                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" placeholder="Juan Dela Cruz" value="{{ old('name') }}" required autofocus>
                            </div>
                            @error('name')
                                <div class="text-danger small mt-1 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Student ID -->
                        <div class="col-md-6">
                            <label for="student_identifier" class="form-label">Student ID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                                <input type="text" name="student_identifier" id="student_identifier" class="form-control @error('student_identifier') is-invalid @enderror" placeholder="20XX-XXXXXX" value="{{ old('student_identifier') }}" required>
                            </div>
                            @error('student_identifier')
                                <div class="text-danger small mt-1 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">HAU Student Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="juan.delacruz@student.hau.edu.ph" value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password with Strength Meter -->
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group position-relative">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Create a strong password" onkeyup="checkStrength()" required>
                            <i class="bi bi-eye-slash toggle-password" id="toggleIcon" onclick="togglePassword('password', 'toggleIcon')"></i>
                        </div>
                        
                        <!-- Strength Meter UI -->
                        <div class="password-strength">
                            <div class="strength-segment" id="seg1"></div>
                            <div class="strength-segment" id="seg2"></div>
                            <div class="strength-segment" id="seg3"></div>
                            <div class="strength-segment" id="seg4"></div>
                        </div>
                        <div class="strength-text text-muted" id="strengthText">Enter a password</div>

                        @error('password')
                            <div class="text-danger small mt-1 fw-semibold"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <div class="input-group position-relative">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm your password" required>
                            <i class="bi bi-eye-slash toggle-password" id="toggleIconConfirm" onclick="togglePassword('password_confirmation', 'toggleIconConfirm')"></i>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-hau w-100 mb-4">
                        Create Account <i class="bi bi-person-check ms-2"></i>
                    </button>

                    <!-- Login Link -->
                    <div class="text-center small text-muted">
                        Already have an account? 
                        <a href="/login" class="auth-link ms-1">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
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

        // Password Strength Meter Logic
        function checkStrength() {
            const password = document.getElementById('password').value;
            const seg1 = document.getElementById('seg1');
            const seg2 = document.getElementById('seg2');
            const seg3 = document.getElementById('seg3');
            const seg4 = document.getElementById('seg4');
            const text = document.getElementById('strengthText');

            let strength = 0;

            // Conditions
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++; // Numbers
            if (password.match(/[^a-zA-Z\d]/)) strength++; // Special characters

            // Reset colors
            const segs = [seg1, seg2, seg3, seg4];
            segs.forEach(seg => seg.style.background = '#e9ecef');

            if (password.length === 0) {
                text.innerText = 'Enter a password';
                text.className = 'strength-text text-muted';
                return;
            }

            if (strength === 1) {
                seg1.style.background = '#dc3545'; // Red
                text.innerText = 'Weak';
                text.className = 'strength-text text-danger';
            } else if (strength === 2) {
                seg1.style.background = '#ffc107'; // Yellow
                seg2.style.background = '#ffc107';
                text.innerText = 'Fair';
                text.className = 'strength-text text-warning';
            } else if (strength === 3) {
                seg1.style.background = '#0dcaf0'; // Blue
                seg2.style.background = '#0dcaf0';
                seg3.style.background = '#0dcaf0';
                text.innerText = 'Good';
                text.className = 'strength-text text-info';
            } else if (strength === 4) {
                seg1.style.background = '#198754'; // Green
                seg2.style.background = '#198754';
                seg3.style.background = '#198754';
                seg4.style.background = '#198754';
                text.innerText = 'Strong';
                text.className = 'strength-text text-success';
            }
        }
    </script>
</body>
</html>