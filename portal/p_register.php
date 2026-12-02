<?php
include('config/vaxora_db.php');

if(isset($_POST['register'])){

  extract($_POST);

  if($password !== $confirm_password){
    die("password does not match");
  }


  $check = "SELECT * FROM users WHERE email = '$email'";

$check_result = mysqli_query($conn, $check);

if (mysqli_num_rows($check_result) > 0) {
    die("This email is already registered. Please use another email.");
}

  $query = "INSERT INTO users(full_name,email,password)
  
  VALUES('$full_name','$email',sha1('$password'))";

  $result = mysqli_query($conn,$query);


  if($result){

    $user_id = mysqli_insert_id($conn);

    $query2 = "INSERT INTO parents(user_id,relationship,city,phone,adress,cnic,e_contact)
    
    VALUES('$user_id','$relationship','$city','$phone','$adress','$cnic','$e_contact')";

    $result2 = mysqli_query($conn,$query2);

    if($result2){
      header("location: r_success.php");
      exit();
    }
    else{
      echo"registration detailed failed";
    }


  }
  else{
    echo "parent registration failesd";
  }

}




?>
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
  
<div class="page-wrapper" id="main-wrapper">
    <div class="vax-auth-shell">

        <div class="vax-auth-card">

            <!-- VAXORA Logo -->
            <a class="text-nowrap logo-img text-center d-block pb-3 w-100">
               <img src="assets/images/logos/vaxora-logo-compact.svg"
                     width="160" alt="VAXORA Logo">
            </a>

            <h4 class="text-center fw-bold mb-1">
                Parent Registration
            </h4>

            <p class="text-center text-muted fs-3 mb-4">
                Create your account to manage your child's vaccination
            </p>

            <form method="POST">

                <div class="row">

                    <!-- Full Name -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Full Name
                        </label>
                        <input type="text" name="full_name"
                               class="form-control"
                               placeholder="Enter your full name"
                               required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Email Address
                        </label>
                        <input type="email" name="email"
                               class="form-control"
                               placeholder="Enter your email"
                               required>
                    </div>

                    <!-- Phone -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Phone Number
                        </label>
                        <input type="tel" name="phone"
                               class="form-control"
                               placeholder="03XXXXXXXXX"
                               required>
                    </div>

                    <!-- CNIC -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            CNIC Number
                        </label>
                        <input type="text" name="cnic"
                               class="form-control"
                               placeholder="XXXXX-XXXXXXX-X"
                               maxlength="15"
                               required>
                    </div>

                    <!-- Relationship -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Relationship with Child
                        </label>
                        <select name="relationship"
                                class="form-control" required>
                            <option value="">Select Relationship</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Guardian">Guardian</option>
                        </select>
                    </div>

                    <!-- City -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            City
                        </label>
                        <input type="text" name="city"
                               class="form-control"
                               placeholder="Enter your city"
                               required>
                    </div>

                    <!-- Address -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Complete Address
                        </label>
                        <textarea name="adress"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter your complete address"
                                  required></textarea>
                    </div>

                    <!-- Emergency Contact -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Emergency Contact Number
                        </label>
                        <input type="tel" name="e_contact"
                               class="form-control"
                               placeholder="Enter emergency contact number"
                               required>
                    </div>

                    <!-- Password -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Password
                        </label>
                        <input type="password" name="password"
                               class="form-control"
                               placeholder="Create password"
                               required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Confirm Password
                        </label>
                        <input type="password"
                               name="confirm_password"
                               class="form-control"
                               placeholder="Confirm password"
                               required>
                    </div>

                </div>

                <!-- Submit -->
                <button type="submit"
                        name="register"
                        class="btn btn-primary w-100 py-8 fs-4 mb-3">
                    Create Parent Account
                </button>

                <p class="text-center mb-0">
                    Already have an account?
                    <a href="login.php" class="fw-semibold">
                        Login
                    </a>
                </p>

            </form>

        </div>
    </div>
</div>

  <script src="assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
