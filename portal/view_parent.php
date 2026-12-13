
<?php
include('auth.php');
include('config/vaxora_db.php');




// Parent ID
if (!isset($_GET['id'])) {
    header("Location: parents.php");
    exit();
}

$id = $_GET['id'];


// Parent Details
$query = "SELECT parents.*, users.full_name, users.email, users.status

          FROM parents

          LEFT JOIN users
          ON parents.user_id = users.id

          WHERE parents.id = '$id'";

$result = mysqli_query($conn, $query);

$parent = mysqli_fetch_array($result);


if (!$parent) {
    header("Location: parents.php");
    exit();
}


// Children Details
$children_query = "SELECT *
                   FROM children
                   WHERE parent_id = '$id'
                   ORDER BY id DESC";

$children_result = mysqli_query($conn, $children_query);


include('base/header.php');

?>


<div class="card w-100">

    <div class="card-body p-4">


        <!-- Page Heading -->

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h4 class="mb-1">Parent Details</h4>
                <p class="text-muted mb-0">
                    Complete information about this parent
                </p>
            </div>

            <a href="parents.php" class="btn btn-light">
                <i class="ti ti-arrow-left"></i>
                Back
            </a>

        </div>


        <hr>


        <!-- Personal Information -->

        <h5 class="mb-4">Personal Information</h5>


        <div class="row g-4">


            <div class="col-md-6">
                <label class="text-muted mb-1">Parent Name</label>
                <h6><?php echo $parent['full_name']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Email Address</label>
                <h6><?php echo $parent['email']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Phone Number</label>
                <h6><?php echo $parent['phone']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">CNIC</label>
                <h6><?php echo $parent['cnic']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Relationship</label>
                <h6><?php echo $parent['relationship']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">City</label>
                <h6><?php echo $parent['city']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Address</label>
                <h6><?php echo $parent['adress']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Emergency Contact</label>
                <h6><?php echo $parent['e_contact']; ?></h6>
            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Account Status</label>

                <?php if ($parent['status'] == 'active') { ?>

                    <h6 class="text-success">Active</h6>

                <?php } else { ?>

                    <h6 class="text-danger">Inactive</h6>

                <?php } ?>

            </div>


            <div class="col-md-6">
                <label class="text-muted mb-1">Parent ID</label>
                <h6><?php echo $parent['id']; ?></h6>
            </div>


        </div>


        <hr class="my-4">


        <!-- Children Information -->

        <h5 class="mb-3">Registered Children</h5>


        <div class="table-responsive">

            <table class="table text-nowrap align-middle mb-0">

                <thead>
                    <tr>
                        <th>Child ID</th>
                        <th>Child Name</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (mysqli_num_rows($children_result) > 0) { ?>

                        <?php while ($child = mysqli_fetch_array($children_result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $child['id']; ?>
                                </td>

                                <td>
                                    <?php echo $child['child_name']; ?>
                                </td>

                                <td>
                                    <?php echo $child['date_of_birth']; ?>
                                </td>

                                <td>
                                    <?php echo $child['gender']; ?>
                                </td>

                                <td>
                                    <?php echo $child['blood_group']; ?>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                This parent has not registered any children.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>


    </div>

</div>


<?php include('base/footer.php'); ?>
