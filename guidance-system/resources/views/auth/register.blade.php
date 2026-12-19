<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - HAU Guidance Portal</title>
    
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

        body { font-family: 'Inter', sans-serif; background-color: var(--bg-subtle); min-height: 100vh; margin: 0; }
        h1, h2, h3, .serif-font { font-family: 'Playfair Display', serif; }

        .auth-wrapper { display: flex; min-height: 100vh; }

        /* --- LEFT SIDE: BRANDING --- */
        .auth-left { /* or .login-left / .register-left */
            flex: 1.1; /* or 1 for register */
            background: linear-gradient(135deg, rgba(106, 0, 0, 0.85) 0%, rgba(60, 0, 0, 0.7) 100%), 
                        url('https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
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
        .auth-right { flex: 1.1; display: flex; align-items: center; justify-content: center; background-color: #ffffff; padding: 3rem 2rem; }
        .auth-form-container { width: 100%; max-width: 500px; animation: slideUp 0.8s ease-out; }

        /* BACK BUTTON */
        .back-home {
            display: inline-flex; align-items: center; color: #6c757d; text-decoration: none;
            font-weight: 600; font-size: 0.9rem; margin-bottom: 2rem; transition: all 0.3s ease;
        }
        .back-home:hover { color: var(--hau-maroon); transform: translateX(-4px); }

        .auth-logo { font-family: 'Playfair Display', serif; color: var(--hau-maroon); font-size: 2rem; font-weight: 800; display: flex; align-items: center; margin-bottom: 1rem; text-decoration: none; }

        .form-label { font-weight: 600; font-size: 0.8rem; color: #4a5568; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }

        /* INPUT FIELDS */
        .input-group { border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transition: all 0.3s ease; background: #fff; }
        .input-group:focus-within { box-shadow: 0 4px 20px rgba(106, 0, 0, 0.08); transform: translateY(-1px); }

        .input-group-text { background-color: #fff; border: 2px solid #e2e8f0; border-right: none; border-radius: 12px 0 0 12px; color: #a0aec0; transition: all 0.3s ease; padding-left: 1.2rem; padding-right: 1rem; }
        .input-group:focus-within .input-group-text { border-color: var(--hau-maroon); color: var(--hau-maroon); }

        .form-control, .form-select { border: 2px solid #e2e8f0; border-left: none; border-radius: 0 12px 12px 0; padding: 0.9rem 1rem 0.9rem 0; font-size: 1rem; transition: all 0.3s ease; font-weight: 500; }
        .form-control:focus, .form-select:focus { border-color: var(--hau-maroon); box-shadow: none; }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #dc3545; }
        .input-group:has(.is-invalid) .input-group-text { border-color: #dc3545; color: #dc3545; }
        .form-control::placeholder { font-weight: 400; color: #cbd5e0; }

        .btn-hau { background-color: var(--hau-maroon); color: white; font-weight: 600; padding: 1rem; border-radius: 12px; transition: all 0.3s; border: 2px solid var(--hau-maroon); font-size: 1.05rem; }
        .btn-hau:hover { background-color: var(--hau-maroon-light); color: white; transform: translateY(-2px); box-shadow: 0 10px 25px rgba(106, 0, 0, 0.25); }
        
        .auth-link { color: var(--hau-maroon); text-decoration: none; font-weight: 600; transition: color 0.3s; }
        .auth-link:hover { color: var(--hau-gold); }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 992px) {
            .auth-wrapper { flex-direction: column; }
            .auth-left { padding: 3rem 1.5rem; min-height: 40vh; position: relative; height: auto; }
            .auth-left h1 { font-size: 2.5rem; }
            .auth-right { padding: 3rem 1rem; }
        }
    </style>
</head>
<body>

    <div class="auth-wrapper">
        <!-- LEFT SIDE -->
        <div class="auth-left">
            <div class="auth-left-content">
                <div class="brand-badge text-white">
                    <i class="bi bi-person-plus-fill me-2 text-gold"></i> NEW STUDENT REGISTRATION
                </div>
                <h1>Join the Portal.</h1>
                <p>Create your secure account to easily book appointments, communicate with counselors, and access university guidance resources.</p>
                
                <div class="quote-box">
                    <p class="mb-0">"Taking the first step is the hardest part. We're glad you're here."</p>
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

                <h3 class="fw-bold mb-1">Create an Account</h3>
                <p class="text-muted small mb-4">Fill in your details below. A temporary password will be sent to your email.</p>

                <form method="POST" action="/register">
                    @csrf
                    
                    <!-- Name Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="last_name" class="form-label">Last Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" placeholder="Dela Cruz" value="{{ old('last_name') }}" required autofocus>
                            </div>
                            @error('last_name') <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="first_name" class="form-label">First Name</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" placeholder="Juan" value="{{ old('first_name') }}" required>
                            </div>
                            @error('first_name') <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Student ID & Department Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="student_identifier" class="form-label">Student ID</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                                <input type="text" name="student_identifier" id="student_identifier" class="form-control @error('student_identifier') is-invalid @enderror" placeholder="20XX-XXXXXX" value="{{ old('student_identifier') }}" required>
                            </div>
                            @error('student_identifier') <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="department" class="form-label">Department</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <select name="department" id="department" class="form-select @error('department') is-invalid @enderror" required>
                                    <option value="" disabled {{ old('department') ? '' : 'selected' }}>Select</option>
                                    <option value="CCJEF" {{ old('department') == 'CCJEF' ? 'selected' : '' }}>CCJEF</option>
                                    <option value="SAS" {{ old('department') == 'SAS' ? 'selected' : '' }}>SAS</option>
                                    <option value="SBA" {{ old('department') == 'SBA' ? 'selected' : '' }}>SBA</option>
                                    <option value="SEA" {{ old('department') == 'SEA' ? 'selected' : '' }}>SEA</option>
                                    <option value="SED" {{ old('department') == 'SED' ? 'selected' : '' }}>SED</option>
                                    <option value="SHTM" {{ old('department') == 'SHTM' ? 'selected' : '' }}>SHTM</option>
                                    <option value="SOC" {{ old('department') == 'SOC' ? 'selected' : '' }}>SOC</option>
                                    <option value="SNAMS" {{ old('department') == 'SNAMS' ? 'selected' : '' }}>SNAMS</option>
                                    <option value="SHS" {{ old('department') == 'SHS' ? 'selected' : '' }}>SHS</option>
                                </select>
                            </div>
                            @error('department') <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">HAU Student Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="juan.delacruz@student.hau.edu.ph" value="{{ old('email') }}" required>
                        </div>
                        @error('email') <div class="text-danger small mt-2 fw-semibold"><i class="bi bi-exclamation-circle-fill me-1"></i>{{ $message }}</div> @enderror
                    </div>

                    <!-- Info Box -->
                    <div class="alert alert-info py-3 small mb-4 border-0 bg-info bg-opacity-10 text-dark d-flex align-items-center" style="border-radius: 12px;">
                        <i class="bi bi-info-circle-fill text-info fs-5 me-3"></i> 
                        <div>A secure temporary password will be generated and sent to your email. You can change it once you log in.</div>
                    </div>

                    <button type="submit" class="btn btn-hau w-100 mb-4 d-flex justify-content-center align-items-center">
                        Create Account <i class="bi bi-person-check ms-2"></i>
                    </button>

                    <div class="text-center small text-muted">
                        Already have an account? 
                        <a href="/login" class="auth-link ms-1">Log in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>