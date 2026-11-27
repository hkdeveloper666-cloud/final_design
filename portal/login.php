<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign In — VAXORA Healthcare Portal</title>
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
        <p class="text-center text-muted fs-3 mb-3">Sign in to your VAXORA Portal</p>

        <div class="vax-role-pills" aria-label="Supported Portals">
          <div class="vax-role-pill is-primary">Admin</div>
          <div class="vax-role-pill">Parent</div>
          <div class="vax-role-pill">Hospital</div>
        </div>

        <form>
          <div class="mb-3">
            <label for="loginEmail" class="form-label fw-semibold">Email or Username</label>
            <input type="email" class="form-control" id="loginEmail" placeholder="name@vaxora.health">
          </div>
          <div class="mb-4">
            <label for="loginPassword" class="form-label fw-semibold">Password</label>
            <input type="password" class="form-control" id="loginPassword" placeholder="Enter your password">
          </div>
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check">
              <input class="form-check-input primary" type="checkbox" value="" id="rememberDevice" checked>
              <label class="form-check-label text-dark fs-3" for="rememberDevice">
                Remember this device
              </label>
            </div>
            <a class="text-primary fw-semibold fs-3" href="./index.php">Forgot Password?</a>
          </div>
          <a href="./index.php" class="btn btn-primary w-100 py-8 fs-4 mb-3">Sign In</a>
          <div class="d-flex align-items-center justify-content-center gap-2">
            <p class="fs-3 mb-0 text-muted">New to VAXORA?</p>
            <a class="text-primary fw-semibold fs-3" href="./register.php">Create an account</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
