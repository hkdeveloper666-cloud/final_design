
<?php
include('auth.php');
include('config/vaxora_db.php');






if(isset($_POST['update_hospital'])){

    $hospital_id = (int)$_POST['hospital_id'];
    $action = $_POST['action'];



    $find_query = "SELECT user_id, approval_status
    FROM hospitals
    WHERE hospital_id = '$hospital_id'";

    $find_result = mysqli_query($conn, $find_query);
    $hospital_data = mysqli_fetch_array($find_result);


    if($hospital_data){

        $hospital_user_id = $hospital_data['user_id'];


    

        if($action == 'approve'){

            $update_query = "UPDATE hospitals
            SET approval_status = 'approved'
            WHERE hospital_id = '$hospital_id'";

            mysqli_query($conn, $update_query);


            $user_update = "UPDATE users
            SET status = 'active'
            WHERE id = '$hospital_user_id'";

            mysqli_query($conn, $user_update);

            header("Location: hospitals.php?approved=1");
            exit();

        }


      

        if($action == 'reject'){

            $update_query = "UPDATE hospitals
            SET approval_status = 'rejected'
            WHERE hospital_id = '$hospital_id'";

            mysqli_query($conn, $update_query);


            $user_update = "UPDATE users
            SET status = 'inactive'
            WHERE id = '$hospital_user_id'";

            mysqli_query($conn, $user_update);

            header("Location: hospitals.php?rejected=1");
            exit();

        }


       

        if($action == 'deactivate' && $hospital_data['approval_status'] == 'approved'){

            $user_update = "UPDATE users
            SET status = 'inactive'
            WHERE id = '$hospital_user_id'";

            mysqli_query($conn, $user_update);

            header("Location: hospitals.php?deactivated=1");
            exit();

        }


        

        if($action == 'activate' && $hospital_data['approval_status'] == 'approved'){

            $user_update = "UPDATE users
            SET status = 'active'
            WHERE id = '$hospital_user_id'";

            mysqli_query($conn, $user_update);

            header("Location: hospitals.php?activated=1");
            exit();

        }

    }

}




$total_query = "SELECT COUNT(*) AS total FROM hospitals";
$total_result = mysqli_query($conn, $total_query);
$total_data = mysqli_fetch_array($total_result);
$total_hospitals = $total_data['total'];


$pending_query = "SELECT COUNT(*) AS total
FROM hospitals
WHERE approval_status = 'pending'";

$pending_result = mysqli_query($conn, $pending_query);
$pending_data = mysqli_fetch_array($pending_result);
$pending_hospitals = $pending_data['total'];


$approved_query = "SELECT COUNT(*) AS total
FROM hospitals
WHERE approval_status = 'approved'";

$approved_result = mysqli_query($conn, $approved_query);
$approved_data = mysqli_fetch_array($approved_result);
$approved_hospitals = $approved_data['total'];


$rejected_query = "SELECT COUNT(*) AS total
FROM hospitals
WHERE approval_status = 'rejected'";

$rejected_result = mysqli_query($conn, $rejected_query);
$rejected_data = mysqli_fetch_array($rejected_result);
$rejected_hospitals = $rejected_data['total'];




$hospitals_query = "SELECT

hospitals.*,
users.full_name,
users.email,
users.status

FROM hospitals

INNER JOIN users
ON hospitals.user_id = users.id

ORDER BY hospitals.hospital_id DESC";

$hospitals_result = mysqli_query($conn, $hospitals_query);


include('base/header.php');

?>


<div class="container-fluid">

    <div class="card w-100">

        <div class="card-body p-4">


          

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>

                    <h4 class="card-title fw-semibold mb-1">
                        Hospitals Management
                    </h4>

                    <p class="text-muted mb-0">
                        Manage registered hospitals and their approval status.
                    </p>

                </div>

                <div class="badge bg-light-primary text-primary p-3">

                    <i class="ti ti-building-hospital me-1"></i>
                    Hospital Administration

                </div>

            </div>


         

            <?php if(isset($_GET['approved'])){ ?>

                <div class="alert alert-success auto-hide-alert">
                    <i class="ti ti-check-circle me-2"></i>
                    Hospital approved successfully!
                </div>

            <?php } ?>


            <?php if(isset($_GET['rejected'])){ ?>

                <div class="alert alert-warning auto-hide-alert">
                    <i class="ti ti-alert-circle me-2"></i>
                    Hospital rejected successfully!
                </div>

            <?php } ?>


            <?php if(isset($_GET['activated'])){ ?>

                <div class="alert alert-success auto-hide-alert">
                    <i class="ti ti-check-circle me-2"></i>
                    Hospital activated successfully!
                </div>

            <?php } ?>


            <?php if(isset($_GET['deactivated'])){ ?>

                <div class="alert alert-danger auto-hide-alert">
                    <i class="ti ti-ban me-2"></i>
                    Hospital deactivated successfully!
                </div>

            <?php } ?>


          

            <div class="row g-3 mb-4">

                <div class="col-md-3">

                    <div class="card border mb-0">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-muted mb-1">
                                        Total Hospitals
                                    </p>

                                    <h4 class="fw-semibold mb-0">
                                        <?php echo $total_hospitals; ?>
                                    </h4>
                                </div>

                                <div class="rounded-circle bg-light-primary p-3">
                                    <i class="ti ti-building-hospital text-primary fs-7"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="card border mb-0">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-muted mb-1">
                                        Pending
                                    </p>

                                    <h4 class="fw-semibold mb-0">
                                        <?php echo $pending_hospitals; ?>
                                    </h4>
                                </div>

                                <div class="rounded-circle bg-light-warning p-3">
                                    <i class="ti ti-clock text-warning fs-7"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="card border mb-0">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-muted mb-1">
                                        Approved
                                    </p>

                                    <h4 class="fw-semibold mb-0">
                                        <?php echo $approved_hospitals; ?>
                                    </h4>
                                </div>

                                <div class="rounded-circle bg-light-success p-3">
                                    <i class="ti ti-circle-check text-success fs-7"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="col-md-3">

                    <div class="card border mb-0">

                        <div class="card-body">

                            <div class="d-flex justify-content-between">

                                <div>
                                    <p class="text-muted mb-1">
                                        Rejected
                                    </p>

                                    <h4 class="fw-semibold mb-0">
                                        <?php echo $rejected_hospitals; ?>
                                    </h4>
                                </div>

                                <div class="rounded-circle bg-light-danger p-3">
                                    <i class="ti ti-circle-x text-danger fs-7"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <div>

                    <h5 class="fw-semibold mb-1">
                        Registered Hospitals
                    </h5>

                    <p class="text-muted mb-0">
                        Review and manage hospital accounts.
                    </p>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table text-nowrap align-middle mb-0">

                    <thead class="text-dark fs-4">

                        <tr>

                            <th>Hospital ID</th>
                            <th>Hospital Name</th>
                            <th>Contact Person</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Hospital Type</th>
                            <th>Registration No.</th>
                            <th>Approval</th>
                            <th>Account</th>
                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if(mysqli_num_rows($hospitals_result) > 0){ ?>

                            <?php while($hospital = mysqli_fetch_array($hospitals_result)){ ?>

                                <tr>

                                    <td>
                                        <span class="fw-semibold">
                                            #<?php echo $hospital['hospital_id']; ?>
                                        </span>
                                    </td>


                                    <td>

                                        <h6 class="fw-semibold mb-0">
                                            <?php echo $hospital['full_name']; ?>
                                        </h6>

                                        <small class="text-muted">
                                            <?php echo $hospital['email']; ?>
                                        </small>

                                    </td>


                                    <td>
                                        <?php echo $hospital['contact_name']; ?>
                                    </td>


                                    <td>
                                        <?php echo $hospital['contact_person_phone']; ?>
                                    </td>


                                    <td>
                                        <?php echo $hospital['city']; ?>
                                    </td>


                                    <td>
                                        <?php echo $hospital['hospital_type']; ?>
                                    </td>


                                    <td>
                                        <?php echo $hospital['registration_number']; ?>
                                    </td>


                                    <td>

                                        <?php if($hospital['approval_status'] == 'pending'){ ?>

                                            <span class="badge bg-light-warning text-warning">
                                                Pending
                                            </span>

                                        <?php } ?>


                                        <?php if($hospital['approval_status'] == 'approved'){ ?>

                                            <span class="badge bg-light-success text-success">
                                                Approved
                                            </span>

                                        <?php } ?>


                                        <?php if($hospital['approval_status'] == 'rejected'){ ?>

                                            <span class="badge bg-light-danger text-danger">
                                                Rejected
                                            </span>

                                        <?php } ?>

                                    </td>


                                    <td>

                                        <?php if($hospital['status'] == 'active'){ ?>

                                            <span class="badge bg-light-success text-success">
                                                Active
                                            </span>

                                        <?php } else { ?>

                                            <span class="badge bg-light-danger text-danger">
                                                Inactive
                                            </span>

                                        <?php } ?>

                                    </td>


                                    <td>

                                        <div class="d-flex gap-2 flex-wrap">


                                            <?php if($hospital['approval_status'] == 'pending' || $hospital['approval_status'] == 'rejected' && $_SESSION['role'] == 'admin'){ ?>

                                               

                                                <form method="POST"
                                                onsubmit="return confirm('Are you sure you want to approve this hospital?');">

                                                    <input type="hidden"
                                                    name="hospital_id"
                                                    value="<?php echo $hospital['hospital_id']; ?>">

                                                    <input type="hidden"
                                                    name="action"
                                                    value="approve">

                                                    <button type="submit"
                                                    name="update_hospital"
                                                    class="btn btn-sm btn-outline-success rounded-2">

                                                        <i class="ti ti-check me-1"></i>
                                                        Approve

                                                    </button>

                                                </form>

                                            <?php } ?>


                                            <?php if($hospital['approval_status'] == 'pending'){ ?>


                                                <form method="POST"
                                                onsubmit="return confirm('Are you sure you want to reject this hospital?');">

                                                    <input type="hidden"
                                                    name="hospital_id"
                                                    value="<?php echo $hospital['hospital_id']; ?>">

                                                    <input type="hidden"
                                                    name="action"
                                                    value="reject">

                                                    <button type="submit"
                                                    name="update_hospital"
                                                    class="btn btn-sm btn-outline-danger rounded-2">

                                                        <i class="ti ti-x me-1"></i>
                                                        Reject

                                                    </button>

                                                </form>

                                            <?php } ?>


                                            <?php if($hospital['approval_status'] == 'approved' && $hospital['status'] == 'active'){ ?>

                                               

                                                <form method="POST"
                                                onsubmit="return confirm('Are you sure you want to deactivate this hospital?');">

                                                    <input type="hidden"
                                                    name="hospital_id"
                                                    value="<?php echo $hospital['hospital_id']; ?>">

                                                    <input type="hidden"
                                                    name="action"
                                                    value="deactivate">

                                                    <button type="submit"
                                                    name="update_hospital"
                                                    class="btn btn-sm btn-outline-danger rounded-2">

                                                        <i class="ti ti-ban me-1"></i>
                                                        Deactivate

                                                    </button>

                                                </form>

                                            <?php } ?>


                                            <?php if($hospital['approval_status'] == 'approved' && $hospital['status'] == 'inactive' ){ ?>

                                               

                                                <form method="POST"
                                                onsubmit="return confirm('Are you sure you want to activate this hospital?');">

                                                    <input type="hidden"
                                                    name="hospital_id"
                                                    value="<?php echo $hospital['hospital_id']; ?>">

                                                    <input type="hidden"
                                                    name="action"
                                                    value="activate">

                                                    <button type="submit"
                                                    name="update_hospital"
                                                    class="btn btn-sm btn-outline-success rounded-2">

                                                        <i class="ti ti-power me-1"></i>
                                                        Activate

                                                    </button>

                                                </form>

                                            <?php } ?>


                                        </div>

                                    </td>

                                </tr>

                            <?php } ?>

                        <?php } else { ?>

                            <tr>

                                <td colspan="10" class="text-center py-5">

                                    <i class="ti ti-building-hospital text-muted" style="font-size:45px;"></i>

                                    <h5 class="mt-3">
                                        No Hospitals Found
                                    </h5>

                                    <p class="text-muted mb-0">
                                        Registered hospitals will appear here.
                                    </p>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>


        </div>

    </div>

</div>


<script>

setTimeout(function(){

    var alerts = document.querySelectorAll('.auto-hide-alert');

    alerts.forEach(function(alert){

        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';

        setTimeout(function(){

            alert.style.display = 'none';

        }, 500);

    });

}, 3000);

</script>


<?php include('base/footer.php'); ?>
