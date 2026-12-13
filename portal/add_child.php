<?php
include('auth.php');


include('config/vaxora_db.php');

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = "SELECT * FROM children WHERE id = '$id'";

    $result = mysqli_query($conn, $query);

    $edit_child = mysqli_fetch_array($result);

}



if(isset($_POST['add_child'])){

    $user_id = $_SESSION['user_id'];

    $query = "SELECT id FROM parents WHERE user_id = '$user_id'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0 ){

        $parent = mysqli_fetch_array($result);
        $parent_id = $parent['id'];

        extract($_POST);

        
        if(isset($child_id)){

            $query2 = "UPDATE children SET
                child_name = '$child_name',
                date_of_birth = '$date_of_birth',
                gender = '$gender',
                blood_group = '$blood_group'
                WHERE id = '$child_id' AND parent_id = '$parent_id'";

            $result2 = mysqli_query($conn, $query2);

            if($result2){
                header("Location: child_detailes.php?updated=1");
                exit();
            }else{
                $error = "Child could not be updated.";
            }

        }else{

            $query2 = "INSERT INTO children
                (parent_id, child_name, date_of_birth, gender, blood_group)
                VALUES
                ('$parent_id', '$child_name', '$date_of_birth', '$gender', '$blood_group')";

            $result2 = mysqli_query($conn, $query2);

            if($result2){
                header("Location: child_detailes.php?success=1");
                exit();
            }else{
                $error = "Child could not be added.";
            }

        }

    }else{
        $error = "Parent record not found.";
    }

}

include('base/header.php');

?>

<section class="vax-auth-shell py-4">

    <div class="container-fluid">

        <div class="row justify-content-center">

            <div class="col-12 col-xl-8">

                <div class="card w-100">

                    <div class="card-body p-4 p-md-5">

                        <!-- Form Heading -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">

                            <div>
                                <h4 class="fw-semibold mb-1">
                                    Add Child
                                </h4>

                                <p class="text-muted mb-0 fs-2">
                                    Register your child's information
                                </p>
                            </div>

                            <span class="vax-pill-badge">
                                Child Registration
                            </span>

                        </div>

                        <hr>

                        <!-- Child Form -->
                        <form method="POST" >

                       <?php if(isset($_GET['id'])){ ?>
                          <input type="hidden" name="child_id" value="<?php echo $edit_child['id']; ?>">
                                <?php } ?>

                            <div class="row g-4">

                                <!-- Child Name -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        Child Full Name
                                    </label>

                                    <input
                                        type="text"
                                        name="child_name"
                                        class="form-control"
                                        value="<?php echo $edit_child['child_name'] ?? ''; ?>"
                                        placeholder="Enter child's full name"
                                        required
                                    >
                                </div>

                                <!-- Date of Birth -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Date of Birth
                                    </label>

                                    <input
                                        type="date"
                                        name="date_of_birth"
                                        value="<?php echo $edit_child['date_of_birth'] ?? ''; ?>"
                                        class="form-control"
                                        required
                                    >
                                </div>

                                <!-- Gender -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Gender
                                    </label>

                                   <select name="gender" class="form-select" required>

                                     <option value="male" <?= ($edit_child['gender'] ?? '') == 'male' ? 'selected' : '' ?>>Male</option>

                                     <option value="female" <?= ($edit_child['gender'] ?? '') == 'female' ? 'selected' : '' ?>>Female</option>

                                     <option value="other" <?= ($edit_child['gender'] ?? '') == 'other' ? 'selected' : '' ?>>Other</option>

                                   </select>
                                </div>

                                <!-- Blood Group -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Blood Group
                                    </label>

                                  <select name="blood_group" class="form-select" required>
    <option value="A+" <?= ($edit_child['blood_group'] ?? '') == 'A+' ? 'selected' : '' ?>>A+</option>
    <option value="A-" <?= ($edit_child['blood_group'] ?? '') == 'A-' ? 'selected' : '' ?>>A-</option>
    <option value="B+" <?= ($edit_child['blood_group'] ?? '') == 'B+' ? 'selected' : '' ?>>B+</option>
    <option value="B-" <?= ($edit_child['blood_group'] ?? '') == 'B-' ? 'selected' : '' ?>>B-</option>
    <option value="O+" <?= ($edit_child['blood_group'] ?? '') == 'O+' ? 'selected' : '' ?>>O+</option>
    <option value="O-" <?= ($edit_child['blood_group'] ?? '') == 'O-' ? 'selected' : '' ?>>O-</option>
    <option value="AB+" <?= ($edit_child['blood_group'] ?? '') == 'AB+' ? 'selected' : '' ?>>AB+</option>
    <option value="AB-" <?= ($edit_child['blood_group'] ?? '') == 'AB-' ? 'selected' : '' ?>>AB-</option>
</select>
                                </div>

                                <!-- Buttons -->
                                <div class="col-12">

                                    <hr>

                                    <div class="d-flex justify-content-end gap-2 flex-wrap">

                                        <a href="child_detailes.php"
                                           class="btn btn-light">
                                            Cancel
                                        </a>

                                        <button
                                            type="submit"
                                            name="add_child"
                                            class="btn btn-primary"
                                        >
                                            <i class="ti ti-plus me-1"></i>
                                           <?php
                                           if(isset($_GET['id'])){
                                              echo "Update Child";
                                            }
                                            else{
                                               echo "Add Child";
                                            }
                                             ?>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include('base/footer.php'); ?>
