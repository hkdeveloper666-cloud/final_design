
<?php
include('auth.php');
include('config/vaxora_db.php');

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? 'all';

$search = mysqli_real_escape_string($conn, $search);



$query = "SELECT * FROM vaccines WHERE 1=1";

if($search != ''){
    $query .= " AND vaccine_name LIKE '%$search%'";
}

if($status != 'all'){
    $query .= " AND status = '$status'";
}

$result = mysqli_query($conn, $query);



$total_query = "SELECT COUNT(*) AS total FROM vaccines";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_array($total_result);



$active_query = "SELECT COUNT(*) AS total FROM vaccines WHERE status = 'active'";
$active_result = mysqli_query($conn, $active_query);
$active_row = mysqli_fetch_array($active_result);



$inactive_query = "SELECT COUNT(*) AS total FROM vaccines WHERE status = 'inactive'";
$inactive_result = mysqli_query($conn, $inactive_query);
$inactive_row = mysqli_fetch_array($inactive_result);



$selected_hospital = '';

if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){

    $hospital_query = "SELECT
    hospitals.hospital_id,
    users.full_name

    FROM hospitals

    INNER JOIN users
    ON hospitals.user_id = users.id";

    $hospital_result = mysqli_query($conn, $hospital_query);


   
    if(isset($_GET['hospital_id']) && $_GET['hospital_id'] != ''){

        $selected_hospital = mysqli_real_escape_string($conn, $_GET['hospital_id']);


        
        $stock_query = "SELECT

        users.full_name,
        vaccines.id,
        vaccines.vaccine_name,
        vaccines.description,
        vaccines.recommended_age,
        vaccines.doses_required,
        vaccines.status,
        hospital_vaccines.available_quantity

        FROM hospital_vaccines

        INNER JOIN hospitals
        ON hospital_vaccines.hospital_id = hospitals.hospital_id

        INNER JOIN users
        ON hospitals.user_id = users.id

        INNER JOIN vaccines
        ON hospital_vaccines.vaccine_id = vaccines.id

        WHERE hospital_vaccines.hospital_id = '$selected_hospital'";

        $stock_result = mysqli_query($conn, $stock_query);

    }

}


if(isset($_GET['updated'])){
    echo "<script>
        alert('Vaccine updated successfully!');
        window.history.replaceState(null, null, window.location.pathname);
    </script>";
}

?>

<?php include('base/header.php'); ?>


<div class="card w-100">

<div class="card-body p-4">


    <!-- Heading -->

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>

            <h5 class="card-title fw-semibold mb-1">
                List of Vaccines
            </h5>

            <p class="text-muted mb-0">
                Manage and monitor all registered vaccines
            </p>

        </div>
                <?php  if($role == 'admin'){ ?>

        <a href="add_vaccine.php" class="btn btn-primary">

            <i class="ti ti-plus me-1"></i>
            Add Vaccine

        </a>

           <?php } ?>

    </div>




    <div class="row g-3 mb-4">


        <div class="col-md-4">

            <div class="card border mb-0">

                <div class="card-body p-3">

                    <p class="text-muted mb-1">
                        Total Vaccines
                    </p>

                    <h4 class="fw-semibold mb-0">
                        <?php echo $total_row['total']; ?>
                    </h4>

                </div>

            </div>

        </div>



        <div class="col-md-4">

            <div class="card border mb-0">

                <div class="card-body p-3">

                    <p class="text-muted mb-1">
                        Active Vaccines
                    </p>

                    <h4 class="fw-semibold mb-0">
                        <?php echo $active_row['total']; ?>
                    </h4>

                </div>

            </div>

        </div>



        <div class="col-md-4">

            <div class="card border mb-0">

                <div class="card-body p-3">

                    <p class="text-muted mb-1">
                        Inactive Vaccines
                    </p>

                    <h4 class="fw-semibold mb-0">
                        <?php echo $inactive_row['total']; ?>
                    </h4>

                </div>

            </div>

        </div>


    </div>




    <form method="GET">

        <div class="row g-3 mb-4">


            <div class="col-md-5">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search vaccine name..."
                       value="<?php echo $search; ?>">

            </div>



            <div class="col-md-3">

                <select name="status" class="form-select">

                    <option value="all"
                    <?php if($status == 'all') echo 'selected'; ?>>
                        All Status
                    </option>


                    <option value="active"
                    <?php if($status == 'active') echo 'selected'; ?>>
                        Active
                    </option>


                    <option value="inactive"
                    <?php if($status == 'inactive') echo 'selected'; ?>>
                        Inactive
                    </option>

                </select>

            </div>



            <div class="col-md-4">

                <button type="submit" class="btn btn-primary">
                    Search
                </button>


                <a href="list_of_vaccines.php" class="btn btn-light">
                    Reset
                </a>

            </div>


        </div>

    </form>



   

    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'){ ?>


    <div class="card border mb-4">

        <div class="card-body">


            <h5 class="fw-semibold mb-3">
                Hospital-wise Vaccine Details
            </h5>



           

            <form method="GET">

                <div class="row g-3">


                    <div class="col-md-8">

                        <select name="hospital_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select Hospital
                            </option>


                            <?php while($hospital = mysqli_fetch_array($hospital_result)){ ?>

                                <option value="<?php echo $hospital['hospital_id']; ?>"

                                <?php

                                if($selected_hospital == $hospital['hospital_id']){
                                    echo 'selected';
                                }

                                ?>>

                                    <?php echo $hospital['full_name']; ?>

                                </option>

                            <?php } ?>


                        </select>

                    </div>



                    <div class="col-md-4">

                        <button type="submit" class="btn btn-primary">
                            View Vaccines
                        </button>

                    </div>


                </div>

            </form>



           

            <?php if($selected_hospital != ''){ ?>


                <hr>


                <h5 class="fw-semibold mb-3">
                    Hospital Added Vaccines
                </h5>



                <div class="table-responsive">

                    <table class="table align-middle text-nowrap">


                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Vaccine Name</th>

                                <th>Description</th>

                                <th>Recommended Age</th>

                                <th>Total Doses</th>

                                <th>Available Quantity</th>

                                <th>Status</th>

                            </tr>

                        </thead>



                        <tbody>


                            <?php if(mysqli_num_rows($stock_result) > 0){ ?>


                                <?php while($stock = mysqli_fetch_array($stock_result)){ ?>


                                    <tr>


                                        <td>
                                            <?php echo $stock['id']; ?>
                                        </td>


                                        <td>

                                            <h6 class="mb-0 fw-semibold">
                                                <?php echo $stock['vaccine_name']; ?>
                                            </h6>

                                        </td>


                                        <td>
                                            <?php echo $stock['description']; ?>
                                        </td>


                                        <td>
                                            <?php echo $stock['recommended_age']; ?>
                                        </td>


                                        <td>
                                            <?php echo $stock['doses_required']; ?>
                                        </td>


                                        <td>
                                            <?php echo $stock['available_quantity']; ?>
                                        </td>


                                        <td>

                                            <span class="vax-status-pill vax-status-available">
                                                <?php echo $stock['status']; ?>
                                            </span>

                                        </td>


                                    </tr>


                                <?php } ?>


                            <?php } else { ?>


                                <tr>

                                    <td colspan="7" class="text-center py-3">

                                        This hospital has not added any vaccines yet.

                                    </td>

                                </tr>


                            <?php } ?>


                        </tbody>


                    </table>

                </div>


            <?php } ?>


        </div>

    </div>


    <?php } ?>




  


    <div class="table-responsive">

        <table class="table text-nowrap align-middle mb-0">


            <thead>

                <tr>

                    <th>#</th>

                    <th>Vaccine Name</th>

                    <th>Vaccine Description</th>

                    <th>Age Group</th>

                    <th>Total Doses</th>

                    <th>Status</th>

                    <?php if($role == 'admin'){ ?>

                    <th>Actions</th>
                  <?php } ?>
                </tr>

            </thead>



            <tbody>


                <?php if(mysqli_num_rows($result) > 0){ ?>


                    <?php while($row = mysqli_fetch_array($result)){ ?>


                        <tr>


                            <td>
                                <?php echo $row['id']; ?>
                            </td>


                            <td>

                                <h6 class="mb-0 fw-semibold">

                                    <?php echo $row['vaccine_name']; ?>

                                </h6>

                            </td>


                            <td>
                                <?php echo $row['description']; ?>
                            </td>


                            <td>
                                <?php echo $row['recommended_age']; ?>
                            </td>


                            <td>
                                <?php echo $row['doses_required']; ?>
                            </td>


                            <td>

                                <span class="vax-status-pill vax-status-available">

                                    <?php echo $row['status']; ?>

                                </span>

                            </td>


                            <td>


                                <div class="d-flex align-items-center gap-2">

                                         <?php if($role == 'admin'){  ?>
                                   

                                    <a href="edit_vaccine.php?id=<?php echo $row['id']; ?>"
                                       class="btn btn-sm btn-light text-primary"
                                       title="Edit Vaccine">

                                        <i class="ti ti-edit">edit</i>

                                    </a>

                                        <?php } ?>

                                   

                                    <?php if($role == 'admin'){ ?>


                                    <?php if($row['status'] == 'active'){ ?>


                                        <form method="POST"
                                              action="change_vaccine_status.php"
                                              style="display:inline;">


                                            <input type="hidden"
                                                   name="id"
                                                   value="<?php echo $row['id']; ?>">


                                            <input type="hidden"
                                                   name="status"
                                                   value="<?php echo $row['status']; ?>">


                                            <button type="submit"
                                                    name="change_status"
                                                    class="btn btn-sm btn-light text-danger"
                                                    title="Deactivate Vaccine"
                                                    onclick="return confirm('Are you sure you want to deactivate this vaccine?')">

                                                <i class="ti ti-ban">Inactive</i>

                                            </button>


                                        </form>


                                    <?php } else { ?>


                                        <form method="POST"
                                              action="change_vaccine_status.php"
                                              style="display:inline;">


                                            <input type="hidden"
                                                   name="id"
                                                   value="<?php echo $row['id']; ?>">


                                            <input type="hidden"
                                                   name="status"
                                                   value="<?php echo $row['status']; ?>">


                                            <button type="submit"
                                                    name="change_status"
                                                    class="btn btn-sm btn-light text-success"
                                                    title="Activate Vaccine"
                                                    onclick="return confirm('Are you sure you want to activate this vaccine?')">

                                                <i class="ti ti-check">Active</i>

                                            </button>


                                        </form>


                                    <?php } ?>

                                    <?php } ?>


                                </div>


                            </td>


                        </tr>


                    <?php } ?>


                <?php } else { ?>


                    <tr>

                        <td colspan="7" class="text-center py-4">

                            No vaccines found!

                        </td>

                    </tr>


                <?php } ?>


            </tbody>


        </table>

    </div>




    <!-- Footer -->

    <div class="mt-4">

        <small class="text-muted">

            Showing <?php echo mysqli_num_rows($result); ?> vaccines

        </small>

    </div>


</div>

</div>



<?php include('base/footer.php'); ?>
