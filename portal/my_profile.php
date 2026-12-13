
<?php
include('auth.php');
include('config/vaxora_db.php');

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent'){
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$message = "";
$message_type = "";

// Parent profile get karna
$query = "SELECT 
users.id AS user_id,
users.full_name,
users.email,
users.status,
parents.id AS parent_id,
parents.relationship,
parents.city,
parents.phone,
parents.adress,
parents.cnic,
parents.e_contact

FROM users

INNER JOIN parents ON users.id = parents.user_id

WHERE users.id = $user_id";

$result = mysqli_query($conn, $query);
$profile = mysqli_fetch_array($result);

if(!$profile){
    die("Parent profile not found!");
}


// Profile update
if(isset($_POST['update_profile'])){

    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $adress = mysqli_real_escape_string($conn, $_POST['adress']);
    $relationship = mysqli_real_escape_string($conn, $_POST['relationship']);
    $e_contact = mysqli_real_escape_string($conn, $_POST['e_contact']);

    // Email duplicate check
    $email_check = "SELECT id FROM users 
    WHERE email = '$email' AND id != '$user_id'";

    $email_result = mysqli_query($conn, $email_check);

    // Phone duplicate check
    $phone_check = "SELECT id FROM parents 
    WHERE phone = '$phone' AND id != '{$profile['parent_id']}'";

    $phone_result = mysqli_query($conn, $phone_check);

    // Address duplicate check
    $address_check = "SELECT id FROM parents 
    WHERE adress = '$adress' AND id != '{$profile['parent_id']}'";

    $address_result = mysqli_query($conn, $address_check);

    if(mysqli_num_rows($email_result) > 0){

        $message = "This email is already registered!";
        $message_type = "danger";

    }
    elseif(mysqli_num_rows($phone_result) > 0){

        $message = "This phone number is already registered!";
        $message_type = "danger";

    }
    elseif(mysqli_num_rows($address_result) > 0){

        $message = "This address is already registered!";
        $message_type = "danger";

    }
    else{

        // Users table update
        $update_user = "UPDATE users SET
        full_name = '$full_name',
        email = '$email'
        WHERE id = '$user_id'";

        mysqli_query($conn, $update_user);

        // Parents table update
        $update_parent = "UPDATE parents SET
        phone = '$phone',
        city = '$city',
        adress = '$adress',
        relationship = '$relationship',
        e_contact = '$e_contact'
        WHERE id = '{$profile['parent_id']}'";

        mysqli_query($conn, $update_parent);

        $message = "Profile updated successfully!";
        $message_type = "success";

        // Updated data dobara get karna
        $result = mysqli_query($conn, $query);
        $profile = mysqli_fetch_array($result);
    }
}

include('base/header.php');

?>

<div class="card w-100">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>
                <h4 class="card-title fw-semibold mb-1">My Profile</h4>
                <p class="text-muted mb-0">
                    Manage your personal information and account details.
                </p>
            </div>

            <div>
                <span class="badge bg-success-subtle text-success">
                    <?php echo ucfirst($profile['status']); ?> Account
                </span>
            </div>

        </div>


        <?php if($message != ""){ ?>

            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">

                <?php echo $message; ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>

            </div>

        <?php } ?>


        <form method="POST">

            <div class="row">

                <div class="col-12 mb-3">
                    <h5 class="fw-semibold">Personal Information</h5>
                    <hr>
                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Full Name</label>

                    <input type="text"
                    name="full_name"
                    class="form-control"
                    value="<?php echo $profile['full_name']; ?>"
                    required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Email Address</label>

                    <input type="email"
                    name="email"
                    class="form-control"
                    value="<?php echo $profile['email']; ?>"
                    required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Phone Number</label>

                    <input type="text"
                    name="phone"
                    class="form-control"
                    value="<?php echo $profile['phone']; ?>"
                    required>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">CNIC</label>

                    <input type="text"
                    class="form-control"
                    value="<?php echo $profile['cnic']; ?>"
                    readonly>

                    <small class="text-muted">CNIC cannot be changed.</small>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Relationship</label>

                    <select name="relationship" class="form-select" required>

                        <option value="Father" <?php if($profile['relationship'] == 'Father') echo 'selected'; ?>>
                            Father
                        </option>

                        <option value="Mother" <?php if($profile['relationship'] == 'Mother') echo 'selected'; ?>>
                            Mother
                        </option>

                        <option value="Guardian" <?php if($profile['relationship'] == 'Guardian') echo 'selected'; ?>>
                            Guardian
                        </option>

                    </select>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">City</label>

                    <input type="text"
                    name="city"
                    class="form-control"
                    value="<?php echo $profile['city']; ?>"
                    required>

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">Address</label>

                    <textarea name="adress"
                    class="form-control"
                    rows="3"
                    required><?php echo $profile['adress']; ?></textarea>

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">Emergency Contact</label>

                    <input type="text"
                    name="e_contact"
                    class="form-control"
                    value="<?php echo $profile['e_contact']; ?>">

                </div>


                <div class="col-12 mt-3 mb-3">

                    <h5 class="fw-semibold">Account Information</h5>
                    <hr>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">User ID</label>

                    <input type="text"
                    class="form-control"
                    value="<?php echo $profile['user_id']; ?>"
                    readonly>

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">Account Status</label>

                    <input type="text"
                    class="form-control"
                    value="<?php echo ucfirst($profile['status']); ?>"
                    readonly>

                </div>


                <div class="col-12 mt-3">

                    <button type="submit" name="update_profile" class="btn btn-primary px-4">

                        <i class="ti ti-device-floppy me-1"></i>
                        Save Changes

                    </button>

                    <button type="reset" class="btn btn-light px-4">

                        Reset

                    </button>

                </div>

            </div>

        </form>

    </div>
</div>


<script>

setTimeout(function(){

    let alert = document.querySelector('.alert');

    if(alert){
        alert.style.display = 'none';
    }

}, 3000);

</script>


<?php include('base/footer.php'); ?>
