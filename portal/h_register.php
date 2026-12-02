<?php

include('config/vaxora_db.php');

if (isset($_POST['register'])) {

    extract($_POST);

    if ($password !== $confirm_password) {
        die("Password does not match");
    }

    $role = 'hospital';
    $status = 'inactive';

    $query = "INSERT INTO users(full_name, email, password, role, status)
    VALUES('$hospital_name', '$email', sha1('$password'), '$role', '$status')";

    $result = mysqli_query($conn, $query);

    if ($result) {

        $user_id = mysqli_insert_id($conn);

        $query2 = "INSERT INTO hospitals(user_id, contact_name, contact_person_phone, city, adress, hospital_type, registration_number)
        VALUES('$user_id', '$contact_person', '$phone', '$city', '$adress', '$hospital_type', '$registration_number')";

        $result2 = mysqli_query($conn, $query2);

        if ($result2) {
            header("Location: hospital_waiting.php");
            exit();
        } else {
            echo "Hospital Details Failed: ";
        }

    } else {
        echo "User Registration Failed: ";
    }
}

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Hospital Registration — VAXORA</title>

  <link rel="shortcut icon" type="image/svg+xml" href="../assets/img/vaxora-favicon.svg" />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/styles.min.css" />
  <link rel="stylesheet" href="assets/css/vaxora-glass.css" />

</head>

<body>

  <div class="page-wrapper" id="main-wrapper"
    data-layout="vertical"
    data-navbarbg="skin6"
    data-sidebartype="full"
    data-sidebar-position="fixed"
    data-header-position="fixed">

    <div class="vax-auth-shell">

      <div class="vax-auth-card">

        <!-- VAXORA Logo -->

        <a href="../index.html" class="text-nowrap logo-img text-center d-block pb-3 w-100">

          <img src="assets/images/logos/vaxora-logo-compact.svg"
            width="170" alt="VAXORA Logo">

        </a>

        <p class="text-center text-muted fs-3 mb-4">
          Register Your Hospital
        </p>


        <form method="POST">

          <!-- Hospital Information -->

          <h5 class="fw-semibold mb-3">
            Hospital Information
          </h5>

          <div class="row">

            <div class="col-md-6 mb-3">

              <label for="hospitalName" class="form-label fw-semibold">
                Hospital Name
              </label>

              <input type="text"
                class="form-control"
                id="hospitalName"
                name="hospital_name"
                placeholder="Enter hospital name"
                required>

            </div>


            <div class="col-md-6 mb-3">

              <label for="hospitalType" class="form-label fw-semibold">
                Hospital Type
              </label>

              <select class="form-control"
                id="hospitalType"
                name="hospital_type"
                required>

                <option value="">Select Hospital Type</option>
                <option value="Government">Government</option>
                <option value="Private">Private</option>

              </select>

            </div>


            <div class="col-md-6 mb-3">

              <label for="registrationNumber" class="form-label fw-semibold">
                Registration Number
              </label>

              <input type="text"
                class="form-control"
                id="registrationNumber"
                name="registration_number"
                placeholder="Enter registration number"
                required>

            </div>


            <div class="col-md-6 mb-3">

              <label for="city" class="form-label fw-semibold">
                City
              </label>

              <input type="text"
                class="form-control"
                id="city"
                name="city"
                placeholder="Enter city"
                required>

            </div>


            <div class="col-12 mb-3">

              <label for="address" class="form-label fw-semibold">
                Hospital Address
              </label>

              <input type="text"
                class="form-control"
                id="address"
                name="adress"
                placeholder="Enter complete hospital address"
                required>

            </div>

          </div>


          <!-- Contact Person Information -->

          <h5 class="fw-semibold mb-3 mt-4">
            Contact Person Information
          </h5>

          <div class="row">

            <div class="col-md-6 mb-3">

              <label for="contactPerson" class="form-label fw-semibold">
                Contact Person Name
              </label>

              <input type="text"
                class="form-control"
                id="contactPerson"
                name="contact_person"
                placeholder="Enter contact person name"
                required>

            </div>


            <div class="col-md-6 mb-3">

              <label for="phone" class="form-label fw-semibold">
                Phone Number
              </label>

              <input type="tel"
                class="form-control"
                id="phone"
                name="phone"
                placeholder="Enter phone number"
                required>

            </div>

          </div>


          <!-- Account Information -->

          <h5 class="fw-semibold mb-3 mt-4">
            Account Information
          </h5>

          <div class="row">

            <div class="col-12 mb-3">

              <label for="email" class="form-label fw-semibold">
                Official Email Address
              </label>

              <input type="email"
                class="form-control"
                id="email"
                name="email"
                placeholder="hospital@example.com"
                required>

            </div>


            <div class="col-md-6 mb-3">

              <label for="password" class="form-label fw-semibold">
                Password
              </label>

              <input type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Create password"
                required>

            </div>


            <div class="col-md-6 mb-4">

              <label for="confirmPassword" class="form-label fw-semibold">
                Confirm Password
              </label>

              <input type="password"
                class="form-control"
                id="confirmPassword"
                name="confirm_password"
                placeholder="Confirm password"
                required>

            </div>

          </div>


          <!-- Submit Button -->

          <button type="submit"
            name="register"
            class="btn btn-primary w-100 py-8 fs-4 mb-3">

            Register Hospital

          </button>


          <!-- Login Link -->

          <div class="d-flex align-items-center justify-content-center gap-2">

            <p class="fs-3 mb-0 text-muted">
              Already have an account?
            </p>

            <a class="text-primary fw-semibold fs-3" href="./login.php">
              Sign In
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
