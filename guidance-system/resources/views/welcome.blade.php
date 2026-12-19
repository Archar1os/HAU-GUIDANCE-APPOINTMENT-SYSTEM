<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAU Guidance Portal</title>
    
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
        }
        
        body { font-family: 'Inter', sans-serif; color: #333; overflow-x: hidden; }
        h1, h2, h3, h4, .serif-font { font-family: 'Playfair Display', serif; }

        /* Brand Colors */
        .bg-hau { background-color: var(--hau-maroon); }
        .text-hau { color: var(--hau-maroon); }
        .text-gold { color: var(--hau-gold); }
        
        .btn-hau { background-color: var(--hau-maroon); color: white; font-weight: 600; transition: all 0.3s; border: 2px solid var(--hau-maroon); }
        .btn-hau:hover { background-color: var(--hau-maroon-light); color: white; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(106, 0, 0, 0.2); }
        
        .btn-outline-hau { border: 2px solid var(--hau-maroon); color: var(--hau-maroon); font-weight: 600; transition: all 0.3s; }
        .btn-outline-hau:hover { background-color: var(--hau-maroon); color: white; transform: translateY(-2px); }

        /* Navbar */
        .navbar { background-color: rgba(255, 255, 255, 0.98); backdrop-filter: blur(10px); box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-top: 4px solid var(--hau-maroon); }
        .navbar-brand { font-family: 'Playfair Display', serif; font-weight: 800; color: var(--hau-maroon) !important; font-size: 1.5rem; }
        .nav-link { position: relative; transition: color 0.3s; }
        .nav-link:hover { color: var(--hau-maroon) !important; }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, rgba(40, 0, 0, 0.85) 0%, rgba(106, 0, 0, 0.75) 100%), 
                        url('https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover; background-position: center; background-attachment: fixed;
            min-height: 90vh; display: flex; align-items: center; position: relative;
        }
        
        .hero-glass {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 24px; padding: 4rem 3rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); color: white;
        }

        .hero h1 { font-size: 3.8rem; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 1.5rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .hero .lead { font-size: 1.2rem; opacity: 0.95; font-weight: 300; }

        /* Feature Cards */
        .feature-card {
            border: none; border-radius: 20px; background: #ffffff; box-shadow: 0 10px 40px rgba(0,0,0,0.04);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); height: 100%; padding: 2.5rem 2rem;
            position: relative; overflow: hidden; z-index: 1;
        }
        .feature-card::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 4px;
            background: var(--hau-gold); transform: scaleX(0); transform-origin: left; transition: transform 0.4s ease; z-index: 2;
        }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 20px 50px rgba(106,0,0,0.08); }
        .feature-card:hover::before { transform: scaleX(1); }

        .icon-wrapper {
            width: 70px; height: 70px; border-radius: 16px; background: rgba(106, 0, 0, 0.05);
            display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; transition: transform 0.4s ease;
        }
        .feature-card:hover .icon-wrapper { transform: scale(1.1) rotate(5deg); background: rgba(106, 0, 0, 0.1); }
        .feature-icon { font-size: 2.2rem; color: var(--hau-maroon); }

        /* How it works */
        .step-item { position: relative; padding: 2rem; }
        .step-circle {
            width: 60px; height: 60px; background-color: var(--hau-maroon); color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold;
            margin: 0 auto 1.5rem; position: relative; z-index: 2; box-shadow: 0 5px 15px rgba(106,0,0,0.3);
        }
        .step-item::after { content: ''; position: absolute; top: 30px; left: 50%; width: 100%; height: 2px; background: rgba(106, 0, 0, 0.2); z-index: 1; }
        .step-item:last-child::after { display: none; }

        /* Trust Section */
        .trust-section { background-color: #f8f9fa; border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 5rem 0; }
        .quote-icon { font-size: 4rem; color: rgba(106, 0, 0, 0.1); line-height: 1; }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(135deg, var(--hau-maroon) 0%, #4a0000 100%);
            color: white; border-radius: 24px; padding: 4rem 2rem; text-align: center;
            box-shadow: 0 20px 40px rgba(106, 0, 0, 0.2);
        }

        /* Footer */
        footer { background-color: #1a1a1a; color: #a0a0a0; padding: 4rem 0 2rem; }
        footer a { color: #a0a0a0; text-decoration: none; transition: color 0.3s; }
        footer a:hover { color: var(--hau-gold); }
        .footer-brand { font-family: 'Playfair Display', serif; font-size: 1.5rem; color: white; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container py-2">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <i class="bi bi-shield-check me-2"></i> HAU Guidance
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link fw-semibold text-muted px-3" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-muted px-3" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link fw-semibold text-muted px-3" href="#how-it-works">How it Works</a></li>
                    
                    @auth
                        <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                            @php $dashboardRoute = '/' . Auth::user()->role; @endphp
                            <a class="btn btn-hau px-4 rounded-pill shadow-sm" href="{{ $dashboardRoute }}">
                                <i class="bi bi-grid-1x2-fill me-1"></i> Go to Dashboard
                            </a>
                        </li>
                    @else
                        <li class="nav-item ms-lg-4 mt-3 mt-lg-0">
                            <a class="btn btn-outline-hau px-4 rounded-pill" href="/login">Log In</a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-hau px-4 rounded-pill shadow-sm" href="/register">Get Started</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="hero-glass text-center animate__animated animate__fadeInUp">
                        <span class="badge bg-white text-hau px-3 py-2 mb-4 rounded-pill fw-bold text-uppercase letter-spacing-1">Holy Angel University</span>
                        <h1>Your Safe Space Starts Here.</h1>
                        <p class="lead mb-5 mx-auto" style="max-width: 700px;">
                            A centralized platform for Angelites to book counseling sessions, manage appointments, and securely connect with the Guidance and Counseling Office.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @auth
                                @php $dashboardRoute = '/' . Auth::user()->role; @endphp
                                <a href="{{ $dashboardRoute }}" class="btn btn-light btn-lg px-5 py-3 fw-bold text-hau rounded-pill shadow">
                                    <i class="bi bi-grid-1x2-fill me-2"></i> Go to Dashboard
                                </a>
                            @else
                                <a href="/register" class="btn btn-light btn-lg px-5 py-3 fw-bold text-hau rounded-pill shadow">Create Account</a>
                            @endauth
                            <a href="#how-it-works" class="btn btn-outline-light btn-lg px-5 py-3 fw-bold rounded-pill">Explore Features</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- FEATURES SECTION -->
    <section id="features" class="container my-5 py-5">
        <div class="text-center mb-5 pb-4">
            <h6 class="text-gold fw-bold text-uppercase letter-spacing-2 mb-2">Why Choose Us</h6>
            <h2 class="display-5 fw-bold text-hau mb-3">Designed for Your Well-being</h2>
            <p class="text-muted lead max-w-600 mx-auto">Built with your privacy, convenience, and academic success in mind.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-wrapper"><i class="bi bi-calendar2-check feature-icon"></i></div>
                    <h4 class="fw-bold mb-3">Seamless Booking</h4>
                    <p class="text-muted mb-0">Request face-to-face or online consultations with Department Counselors based on real-time availability.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-wrapper"><i class="bi bi-shield-lock-fill feature-icon"></i></div>
                    <h4 class="fw-bold mb-3">Confidential & Secure</h4>
                    <p class="text-muted mb-0">Your data is protected. Case notes and session details are strictly accessible only to authorized counselors.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="icon-wrapper"><i class="bi bi-bell-fill feature-icon"></i></div>
                    <h4 class="fw-bold mb-3">Smart Notifications</h4>
                    <p class="text-muted mb-0">Get instant alerts via Email, SMS, and Microsoft Teams for appointment confirmations and follow-ups.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TRUST SECTION -->
    <section class="trust-section">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-8 text-center">
                    <i class="bi bi-quote quote-icon"></i>
                    <h3 class="fw-bold text-hau mb-4" style="font-size: 2rem; line-height: 1.4;">
                        "We believe that seeking help is a sign of strength, not weakness. Every Angelite deserves a safe, confidential space to be heard."
                    </h3>
                    <p class="text-muted fw-bold text-uppercase letter-spacing-1 mb-0">— HAU Guidance and Counseling Office</p>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section id="how-it-works" class="bg-white py-5">
        <div class="container py-5">
            <div class="text-center mb-5 pb-3">
                <h2 class="display-5 fw-bold text-hau mb-3">How It Works</h2>
                <p class="text-muted lead">Three simple steps to get the support you need.</p>
            </div>
            
            <div class="row text-center g-4">
                <div class="col-md-4 step-item">
                    <div class="step-circle">1</div>
                    <h5 class="fw-bold mb-2">Register</h5>
                    <p class="text-muted px-3">Create an account using your official <br> <strong class="text-hau">@student.hau.edu.ph</strong> email address.</p>
                </div>
                <div class="col-md-4 step-item">
                    <div class="step-circle">2</div>
                    <h5 class="fw-bold mb-2">Book Appointment</h5>
                    <p class="text-muted px-3">Choose your preferred date, time, and consultation mode (Face-to-face or Online).</p>
                </div>
                <div class="col-md-4 step-item">
                    <div class="step-circle">3</div>
                    <h5 class="fw-bold mb-2">Connect</h5>
                    <p class="text-muted px-3">Wait for counselor approval and receive your meeting link or room assignment securely.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION BANNER -->
    <section class="container mb-5 pb-5">
        <div class="cta-banner">
            <h2 class="display-6 fw-bold mb-3">Ready to take the first step?</h2>
            <p class="lead mb-4 opacity-75">Your journey to well-being starts with a single click. We are here for you.</p>
            @auth
                @php $dashboardRoute = '/' . Auth::user()->role; @endphp
                <a href="{{ $dashboardRoute }}" class="btn btn-light btn-lg px-5 py-3 fw-bold text-hau rounded-pill shadow">
                    Go to Dashboard <i class="bi bi-arrow-right ms-2"></i>
                </a>
            @else
                <a href="/register" class="btn btn-light btn-lg px-5 py-3 fw-bold text-hau rounded-pill shadow">Register Now</a>
            @endauth
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5 mb-4">
                    <h5 class="footer-brand mb-3"><i class="bi bi-shield-check me-2 text-gold"></i>HAU Guidance Portal</h5>
                    <p class="small mb-3">An official administrative support tool for the Holy Angel University Guidance and Counseling Office. Built for student welfare and data privacy.</p>
                    <p class="small fst-italic text-gold">"Laus Deo Semper"</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h6 class="text-white fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="/login"><i class="bi bi-chevron-right small me-1"></i> Login</a></li>
                        <li class="mb-2"><a href="/register"><i class="bi bi-chevron-right small me-1"></i> Register</a></li>
                        <li class="mb-2"><a href="#"><i class="bi bi-chevron-right small me-1"></i> Data Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <h6 class="text-white fw-bold mb-3">Contact Us</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2 text-gold"></i> Angeles City, Pampanga</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2 text-gold"></i> guidance@hau.edu.ph</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2 text-gold"></i> (045) 887-5748</li>
                    </ul>
                </div>
            </div>
            <hr class="border-secondary mt-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap pt-2 small">
                <div>&copy; 2026 Holy Angel University - Guidance and Counseling Office.</div>
                <div>All rights reserved.</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>