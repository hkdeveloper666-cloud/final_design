<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose Registration | VAXORA</title>

    <!-- Your existing stylesheet -->
    <link rel="stylesheet" href="assets/css/vaxora-glass.css">
    <link rel="stylesheet" href="assets/css/register_choice.css">

    <!-- Google Font (optional) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

<main class="vax-register-page">

    <div class="register-glow glow-one"></div>
    <div class="register-glow glow-two"></div>

    <div class="register-container">

        <!-- Brand -->
        <header class="register-header">
            <a href="index.php" class="register-brand">
                <span class="brand-symbol">V</span>
                <span>VAXORA</span>
            </a>

            <span class="secure-label">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>
                Secure Registration
            </span>
        </header>

        <!-- Heading -->
        <section class="register-intro">
            <span class="intro-tag">WELCOME TO VAXORA</span>

            <h1>Let's get you <span>started.</span></h1>

            <p>
                Choose your account type to access our healthcare
                and vaccination management platform.
            </p>
        </section>

        <!-- Registration Cards -->
        <section class="registration-options">

            <!-- Parent Card -->
            <a href="p_register.php" class="registration-card parent-card">

                <div class="card-top">
                    <span class="card-category">FOR FAMILIES</span>

                    <span class="card-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </span>
                </div>

                <div class="illustration parent-illustration">
                    <svg viewBox="0 0 220 170" fill="none">

                        <circle cx="110" cy="85" r="72" fill="#e9eaff"/>
                        <circle cx="110" cy="85" r="58" fill="#f5f5ff"/>

                        <!-- Parent -->
                        <circle cx="91" cy="59" r="19"
                                fill="#FFD8BE" stroke="#5b6cf9" stroke-width="2"/>

                        <path d="M73 57c1-19 29-27 37-7"
                              stroke="#475569" stroke-width="7"
                              stroke-linecap="round"/>

                        <path d="M52 132c0-30 16-49 39-49s39 19 39 49"
                              fill="#7C83FA" stroke="#5b6cf9" stroke-width="2"/>

                        <!-- Child -->
                        <circle cx="148" cy="91" r="14"
                                fill="#FFD8BE" stroke="#38bdf8" stroke-width="2"/>

                        <path d="M135 88c3-15 23-19 27-3"
                              stroke="#475569" stroke-width="5"
                              stroke-linecap="round"/>

                        <path d="M128 132c0-20 8-30 20-30s20 10 20 30"
                              fill="#7DD3FC" stroke="#38bdf8" stroke-width="2"/>

                        <!-- Medical plus -->
                        <circle cx="173" cy="40" r="15" fill="#ffffff"/>
                        <path d="M173 32v16M165 40h16"
                              stroke="#10b981" stroke-width="3"
                              stroke-linecap="round"/>

                        <path d="M42 46l4 4 4-4"
                              stroke="#a78bfa" stroke-width="2"
                              stroke-linecap="round"/>

                    </svg>
                </div>

                <div class="card-content">
                    <h2>Register as a Parent</h2>

                    <p>
                        Create your family account, add your children
                        and keep track of their vaccination schedules.
                    </p>

                    <div class="card-features">
                        <span>✓ Child Profiles</span>
                        <span>✓ Vaccination History</span>
                        <span>✓ Appointment Tracking</span>
                    </div>
                </div>

                <div class="card-footer">
                    <span>Create Parent Account</span>
                    <span class="footer-arrow">→</span>
                </div>

            </a>


            <!-- Hospital Card -->
            <a href="h_register.php" class="registration-card hospital-card">

                <div class="card-top">
                    <span class="card-category">FOR HEALTHCARE PROVIDERS</span>

                    <span class="card-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </span>
                </div>

                <div class="illustration hospital-illustration">
                    <svg viewBox="0 0 220 170" fill="none">

                        <circle cx="110" cy="85" r="72" fill="#e0f5ff"/>
                        <circle cx="110" cy="85" r="58" fill="#f0faff"/>

                        <!-- Hospital -->
                        <rect x="58" y="38" width="104" height="95"
                              rx="10" fill="#ffffff"
                              stroke="#38bdf8" stroke-width="2.5"/>

                        <path d="M94 38V25h32v13"
                              stroke="#5b6cf9" stroke-width="2.5"
                              stroke-linejoin="round"/>

                        <!-- Medical Cross -->
                        <rect x="100" y="49" width="20" height="38"
                              rx="4" fill="#e9eaff"/>
                        <path d="M110 56v24M102 68h16"
                              stroke="#5b6cf9" stroke-width="4"
                              stroke-linecap="round"/>

                        <!-- Windows -->
                        <rect x="70" y="97" width="19" height="19"
                              rx="4" fill="#dff5ff"/>
                        <rect x="131" y="97" width="19" height="19"
                              rx="4" fill="#dff5ff"/>

                        <!-- Entrance -->
                        <path d="M99 133v-25a11 11 0 0 1 22 0v25"
                              fill="#c7eaff" stroke="#38bdf8" stroke-width="2"/>

                        <!-- Floating medical icon -->
                        <circle cx="165" cy="45" r="16" fill="#ffffff"/>
                        <path d="M165 36v18M156 45h18"
                              stroke="#10b981" stroke-width="3"
                              stroke-linecap="round"/>

                    </svg>
                </div>

                <div class="card-content">
                    <h2>Register as a Hospital</h2>

                    <p>
                        Register your healthcare facility and manage
                        vaccination services through VAXORA.
                    </p>

                    <div class="card-features">
                        <span>✓ Hospital Profile</span>
                        <span>✓ Vaccine Management</span>
                        <span>✓ Patient Records</span>
                    </div>
                </div>

                <div class="card-footer">
                    <span>Create Hospital Account</span>
                    <span class="footer-arrow">→</span>
                </div>

            </a>

        </section>

        <!-- Footer -->
        <footer class="register-footer">
            <p>Already have an account?
                <a href="login.php">Sign in</a>
            </p>

            <span>© 2026 VAXORA Healthcare Platform</span>
        </footer>

    </div>

</main>

</body>
</html>