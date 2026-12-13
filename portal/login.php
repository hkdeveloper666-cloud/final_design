<?php

include('config/vaxora_db.php');

if(isset($_POST['login'])){

    extract($_POST);

    $query = "SELECT * FROM users
              WHERE email = '$email'
              AND password = sha1('$password')";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $user = mysqli_fetch_array($result);

        if($user['status'] == 'active' && $user['role'] == 'parent'){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            $error2 = "welcome" . $user['full_name'];

            header('Location: index.php');
            exit();

        }

        elseif($user['status'] == 'active' && $user['role'] == 'hospital'){

            $user_id = $user['id'];

            $query2 = "SELECT * FROM hospitals
                       WHERE user_id = '$user_id'
                       AND approval_status = 'approved'";

            $result2 = mysqli_query($conn, $query2);

            if(mysqli_num_rows($result2) > 0){

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                $error2 = "welcome" . $user['full_name'];

                header('Location: index.php');
                exit();

            }else{

                $error = "Hospital is not approved yet.";

            }

        }

        elseif($user['status'] == 'active' && $user['role'] == 'admin'){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];

            $error2 = "welcome" . $user['full_name'];

            header('Location: index.php');
            exit();

        }

        else{

            $error = "Account is inactive or role is invalid.";

        }

    }else{

        $error = "Invalid email or password.";

    }

}

?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign In — VAXORA Healthcare Portal</title>

    <link rel="shortcut icon" type="image/svg+xml"
        href="../assets/img/vaxora-favicon.svg" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="assets/css/styles.min.css" />
    <link rel="stylesheet" href="assets/css/vaxora-glass.css" />

    <style>

        .login-card {
            max-width: 460px;
            width: 100%;
            padding: 38px 34px;
        }

        .login-heading {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -0.8px;
            color: var(--bs-heading-color, inherit);
            margin-bottom: 8px;
        }

        .login-description {
            font-size: 14px;
            line-height: 1.7;
            color: var(--bs-secondary-color, #777);
            margin-bottom: 30px;
        }

        .login-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .login-input {
            height: 52px;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 14px;
        }

        .login-input:focus {
            border-color: #6878f5;
            box-shadow: 0 0 0 3px rgba(104, 120, 245, 0.12);
        }

        .login-button {
            height: 52px;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: 0.2px;
            transition: all 0.25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 22px rgba(91, 108, 249, 0.22);
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 26px 0;
            color: var(--bs-secondary-color, #888);
            font-size: 12px;
        }

        .login-divider::before,
        .login-divider::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--vax-border, rgba(128,128,128,0.2));
        }

        .login-footer {
            font-size: 13px;
            color: var(--bs-secondary-color, #777);
        }

        .login-footer a {
            font-weight: 700;
            text-decoration: none;
        }

        .login-security {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            font-size: 12px;
            color: var(--bs-secondary-color, #888);
            margin-top: 25px;
        }

        .login-security svg {
            width: 15px;
            height: 15px;
            stroke: #22c55e;
            fill: none;
            stroke-width: 2;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 30px 22px;
            }

            .login-heading {
                font-size: 24px;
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

            <div class="vax-auth-card login-card">

                <!-- VAXORA Logo -->

                <a href="../index.html"
                    class="text-nowrap logo-img text-center d-block pb-4 w-100">

                    <img src="assets/images/logos/vaxora-logo-compact.svg"
                        width="175"
                        alt="VAXORA Logo">

                </a>


                <!-- Login Heading -->

                <div class="text-center">

                    <h2 class="login-heading">
                        Welcome Back!
                    </h2>

                    <p class="login-description">
                        Sign in to your VAXORA account and
                        continue managing your healthcare journey.
                    </p>

                </div>


                <!-- Login Form -->

                <form method="POST">

                    <!-- Email -->

                    <div class="mb-4">

                        <label for="loginEmail"
                            class="form-label login-label">

                            Email Address

                        </label>

                        <input
                            type="email"
                            class="form-control login-input"
                            id="loginEmail"
                            name="email"
                            placeholder="Enter your email address"
                            autocomplete="username"
                            required>

                    </div>


                    <!-- Password -->

                    <div class="mb-3">

                        <label for="loginPassword"
                            class="form-label login-label">

                            Password

                        </label>

                        <input
                            type="password"
                            class="form-control login-input"
                            id="loginPassword"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>

                    </div>


                    <!-- Remember & Forgot Password -->

                    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">

                     <?php if(isset($error) && !empty($error)){ ?>

                         <div class="alert alert-danger">
                           <?php echo $error; ?>
                         </div>

                    <?php } ?>

                     <?php if(isset($error2)){ ?>

    <div class="alert alert-success">
        <?php echo $error2; ?>
    </div>

<?php } ?>
                       
                    </div>


                    <!-- Sign In Button -->

                    <button
                        type="submit"
                        name="login"
                        class="btn btn-primary login-button w-100">

                        Sign In

                    </button>


                    <!-- Divider -->

                    <div class="login-divider">
                        NEW TO VAXORA?
                    </div>


                    <!-- Registration Link -->

                    <div class="text-center login-footer">

                        Don't have an account?

                        <a href="register_choise.php"
                            class="text-primary ms-1">

                            Create an account

                        </a>

                    </div>


                  

                   
                </form>

            </div>

        </div>

    </div>


    <script src="assets/libs/jquery/dist/jquery.min.js"></script>

    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
