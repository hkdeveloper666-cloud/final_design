
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registration Successful — VAXORA</title>

    <link rel="shortcut icon" type="image/svg+xml"
        href="../assets/img/vaxora-favicon.svg" />

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/styles.min.css">
    <link rel="stylesheet" href="assets/css/vaxora-glass.css">

    <style>
        .success-card {
            max-width: 520px;
            width: 100%;
            text-align: center;
            padding: 45px 35px;
        }

        .success-icon {
            width: 95px;
            height: 95px;
            margin: 0 auto 25px;
            border-radius: 50%;
            background: rgba(34, 197, 94, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: popIn 0.6s ease;
        }

        .success-icon svg {
            width: 52px;
            height: 52px;
            stroke: #22c55e;
            stroke-width: 2.5;
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .success-title {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .success-description {
            color: var(--bs-secondary-color, #777);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .redirect-text {
            font-size: 13px;
            color: var(--bs-secondary-color, #777);
            margin-bottom: 12px;
        }

        .redirect-time {
            color: #22c55e;
            font-weight: 800;
        }

        .success-progress {
            width: 100%;
            height: 5px;
            background: rgba(128, 128, 128, 0.15);
            border-radius: 20px;
            overflow: hidden;
        }

        .success-progress-bar {
            height: 100%;
            width: 0%;
            background: #22c55e;
            border-radius: 20px;
            animation: progress 2.5s linear forwards;
        }

        @keyframes popIn {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            70% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        @keyframes progress {
            from { width: 0%; }
            to { width: 100%; }
        }

        @media (max-width: 480px) {
            .success-card {
                padding: 35px 22px;
            }

            .success-title {
                font-size: 23px;
            }
        }
    </style>

</head>

<body>

    <div class="page-wrapper" id="main-wrapper"
        data-layout="vertical"
        data-navbarbg="skin6"
        data-sidebartype="full"
        data-sidebar-position="fixed"
        data-header-position="fixed">

        <div class="vax-auth-shell">

            <div class="vax-auth-card success-card">

                <!-- VAXORA Logo -->

                <a href="../index.html"
                    class="text-nowrap text-center d-block pb-4">

                    <img src="assets/images/logos/vaxora-logo-compact.svg"
                        width="170" alt="VAXORA Logo">

                </a>

                <!-- Success Icon -->

                <div class="success-icon">

                    <svg viewBox="0 0 52 52">
                        <path d="M14 27 L22 35 L39 17"></path>
                    </svg>

                </div>

                <!-- Success Message -->

                <h2 class="success-title">
                    Registration Successful!
                </h2>

                <p class="success-description">
                    Your account has been created successfully.
                    You can now sign in to your VAXORA account.
                </p>

                <!-- Redirect Countdown -->

                <p class="redirect-text">
                    Redirecting to login in
                    <span class="redirect-time" id="countdown">2.5</span>
                    seconds...
                </p>

                <div class="success-progress">
                    <div class="success-progress-bar"></div>
                </div>

            </div>

        </div>

    </div>

    <script>

        let timeLeft = 2.5;

        let countdown = document.getElementById("countdown");

        let timer = setInterval(function () {

            timeLeft -= 0.1;

            if (timeLeft <= 0) {

                clearInterval(timer);

                window.location.href = "login.php";

            } else {

                countdown.textContent = timeLeft.toFixed(1);

            }

        }, 100);

    </script>

</body>
</html>
