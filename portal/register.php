<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register — VAXORA Healthcare Portal</title>
  <link rel="shortcut icon" type="image/svg+xml" href="../assets/img/vaxora-favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/styles.min.css" />
  <link rel="stylesheet" href="assets/css/vaxora-glass.css" />
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div class="vax-auth-shell">
      <div class="vax-auth-card">
        <a href="../index.html" class="text-nowrap logo-img text-center d-block pb-3 w-100">
          <img src="assets/images/logos/vaxora-logo-compact.svg" width="170" alt="VAXORA Logo">
        </a>
        <p class="text-center text-muted fs-3 mb-3">Create a Parent or Hospital Account</p>

        <form>
          <div class="mb-3">
            <label for="regName" class="form-label fw-semibold">Full Name / Hospital Name</label>
            <input type="text" class="form-control" id="regName" placeholder="Enter name">
          </div>
          <div class="mb-3">
            <label for="regEmail" class="form-label fw-semibold">Email Address</label>
            <input type="email" class="form-control" id="regEmail" placeholder="name@example.com">
          </div>
          <div class="mb-4">
            <label for="regPassword" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control" id="regPassword" placeholder="Create a secure password">
          </div>
          <a href="./index.php" class="btn btn-primary w-100 py-8 fs-4 mb-3">Sign Up</a>
          <div class="d-flex align-items-center justify-content-center gap-2">
            <p class="fs-3 mb-0 text-muted">Already have an account?</p>
            <a class="text-primary fw-semibold fs-3" href="./login.php">Sign In</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
