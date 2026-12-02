<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registration Successful — VAXORA</title>

    <link rel="shortcut icon" type="image/svg+xml"
          href="../assets/img/vaxora-favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="assets/css/vaxora-glass.css">

</head>

<body>

<div class="page-wrapper" id="main-wrapper">

    <div class="vax-auth-shell">

        <div class="vax-auth-card text-center">

            <!-- VAXORA Logo -->
            <a class="text-nowrap logo-img d-block pb-4">
                <img src="assets/images/logos/vaxora-logo-compact.svg"
                     width="160" alt="VAXORA Logo">
            </a>


            <!-- Success Icon -->
            <div class="mb-4">

                <svg width="85" height="85" viewBox="0 0 100 100"
                     fill="none" xmlns="http://www.w3.org/2000/svg">

                    <circle cx="50" cy="50" r="45"
                            fill="#16A34A" fill-opacity="0.12"/>

                    <circle cx="50" cy="50" r="34"
                            stroke="#16A34A" stroke-width="3"/>

                    <path d="M32 50L44 62L68 38"
                          stroke="#16A34A"
                          stroke-width="5"
                          stroke-linecap="round"
                          stroke-linejoin="round"/>

                </svg>

            </div>


            <!-- Success Message -->
            <h3 class="fw-bold mb-2">
                Registration Successful!
            </h3>

            <p class="text-muted fs-3 mb-4">
                Your hospital registration has been submitted
                successfully.
            </p>


            <!-- Pending Status -->
            <div class="p-3 mb-4 rounded-3"
                 style="background: rgba(245, 158, 11, 0.10);
                        border: 1px solid rgba(245, 158, 11, 0.25);">

                <h5 class="fw-bold mb-2"
                    style="color: #D97706;">

                    <span class="me-2">●</span>
                    Waiting for Admin Approval

                </h5>

                <p class="text-muted mb-0">
                    Your account is currently under review.
                    You will be able to access your hospital
                    dashboard once the administrator approves
                    your registration.
                </p>

            </div>


            <!-- Next Steps -->
            <h5 class="fw-bold mb-3">
                What's Next?
            </h5>

            <div class="text-start mb-4">

                <div class="d-flex align-items-start mb-3">

                    <div class="me-3">
                        <span class="badge bg-primary rounded-circle p-2">
                            1
                        </span>
                    </div>

                    <div>
                        <h6 class="fw-semibold mb-1">
                            Registration Received
                        </h6>

                        <p class="text-muted mb-0 fs-2">
                            Your hospital details have been
                            received successfully.
                        </p>
                    </div>

                </div>


                <div class="d-flex align-items-start mb-3">

                    <div class="me-3">
                        <span class="badge bg-primary rounded-circle p-2">
                            2
                        </span>
                    </div>

                    <div>
                        <h6 class="fw-semibold mb-1">
                            Admin Verification
                        </h6>

                        <p class="text-muted mb-0 fs-2">
                            Our administrator will review
                            your submitted information.
                        </p>
                    </div>

                </div>


                <div class="d-flex align-items-start">

                    <div class="me-3">
                        <span class="badge bg-primary rounded-circle p-2">
                            3
                        </span>
                    </div>

                    <div>
                        <h6 class="fw-semibold mb-1">
                            Access Your Dashboard
                        </h6>

                        <p class="text-muted mb-0 fs-2">
                            After approval, you can log in
                            to your hospital account.
                        </p>
                    </div>

                </div>

            </div>


            <!-- Login Button -->
            <a href="login.php"
               class="btn btn-primary w-100 py-3 mb-3">

                Go to Login

            </a>

            <p class="text-muted fs-2 mb-0">
                Thank you for choosing VAXORA Healthcare Portal.
            </p>

        </div>

    </div>

</div>

<script src="assets/libs/jquery/dist/jquery.min.js"></script>
<script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
