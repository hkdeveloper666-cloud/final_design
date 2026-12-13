
<?php

include('auth.php');
include('config/vaxora_db.php');


$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];



$total_children = 0;
$total_bookings = 0;
$pending_bookings = 0;
$approved_bookings = 0;
$completed_bookings = 0;
$total_records = 0;
$total_vaccines = 0;
$total_stock = 0;
$total_parents = 0;
$total_hospitals = 0;
$active_hospitals = 0;
$pending_hospitals = 0;



$upcoming_result = false;



if ($role == 'admin') {

    // Total Parents
    $query = "SELECT COUNT(*) AS total FROM parents";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_parents = $data['total'];


    
    $query = "SELECT COUNT(*) AS total FROM children";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_children = $data['total'];


    
    $query = "SELECT COUNT(*) AS total FROM hospitals";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_hospitals = $data['total'];


  
    $query = "SELECT COUNT(*) AS total
              FROM hospitals
              INNER JOIN users ON hospitals.user_id = users.id
              WHERE hospitals.approval_status = 'approved'
              AND users.status = 'active'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $active_hospitals = $data['total'];


    
    $query = "SELECT COUNT(*) AS total
              FROM hospitals
              WHERE approval_status = 'pending'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $pending_hospitals = $data['total'];


    
    $query = "SELECT COUNT(*) AS total
              FROM vaccines
              WHERE status = 'active'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_vaccines = $data['total'];


  
    $query = "SELECT COUNT(*) AS total FROM bookings";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_bookings = $data['total'];


  
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE status = 'pending'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $pending_bookings = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE status = 'approved'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $approved_bookings = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE status = 'completed'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $completed_bookings = $data['total'];


  
    $upcoming_query = "SELECT bookings.*,
                       children.child_name,
                       vaccines.vaccine_name,
                       users.full_name AS hospital_name

                       FROM bookings

                       INNER JOIN children
                       ON bookings.child_id = children.id

                       INNER JOIN vaccines
                       ON bookings.vaccine_id = vaccines.id

                       INNER JOIN hospitals
                       ON bookings.hospital_id = hospitals.hospital_id

                       INNER JOIN users
                       ON hospitals.user_id = users.id

                       WHERE bookings.status = 'approved'
                       AND bookings.appointment_date >= NOW()

                       ORDER BY bookings.appointment_date ASC
                       LIMIT 5";

    $upcoming_result = mysqli_query($conn, $upcoming_query);

}



elseif ($role == 'parent') {


    $query = "SELECT id FROM parents
              WHERE user_id = '$user_id'";

    $result = mysqli_query($conn, $query);
    $parent = mysqli_fetch_array($result);

    if (!$parent) {
        die("Parent profile not found.");
    }

    $parent_id = $parent['id'];


   
    $query = "SELECT COUNT(*) AS total
              FROM children
              WHERE parent_id = '$parent_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_children = $data['total'];


  
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              INNER JOIN children
              ON bookings.child_id = children.id
              WHERE children.parent_id = '$parent_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_bookings = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              INNER JOIN children
              ON bookings.child_id = children.id
              WHERE children.parent_id = '$parent_id'
              AND bookings.status = 'pending'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $pending_bookings = $data['total'];


    $query = "SELECT COUNT(*) AS total
              FROM bookings
              INNER JOIN children
              ON bookings.child_id = children.id
              WHERE children.parent_id = '$parent_id'
              AND bookings.status = 'approved'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $approved_bookings = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              INNER JOIN children
              ON bookings.child_id = children.id
              WHERE children.parent_id = '$parent_id'
              AND bookings.status = 'completed'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $completed_bookings = $data['total'];


    
    $upcoming_query = "SELECT bookings.*,
                       children.child_name,
                       vaccines.vaccine_name,
                       users.full_name AS hospital_name

                       FROM bookings

                       INNER JOIN children
                       ON bookings.child_id = children.id

                       INNER JOIN vaccines
                       ON bookings.vaccine_id = vaccines.id

                       INNER JOIN hospitals
                       ON bookings.hospital_id = hospitals.hospital_id

                       INNER JOIN users
                       ON hospitals.user_id = users.id

                       WHERE children.parent_id = '$parent_id'
                       AND bookings.status = 'approved'
                       AND bookings.appointment_date >= NOW()

                       ORDER BY bookings.appointment_date ASC
                       LIMIT 5";

    $upcoming_result = mysqli_query($conn, $upcoming_query);

}



elseif ($role == 'hospital') {

    $query = "SELECT hospital_id
              FROM hospitals
              WHERE user_id = '$user_id'";

    $result = mysqli_query($conn, $query);
    $hospital = mysqli_fetch_array($result);

    if (!$hospital) {
        die("Hospital profile not found.");
    }

    $hospital_id = $hospital['hospital_id'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE hospital_id = '$hospital_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_bookings = $data['total'];


    
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE hospital_id = '$hospital_id'
              AND status = 'pending'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $pending_bookings = $data['total'];


    
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE hospital_id = '$hospital_id'
              AND status = 'approved'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $approved_bookings = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM bookings
              WHERE hospital_id = '$hospital_id'
              AND status = 'completed'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $completed_bookings = $data['total'];


  
    $query = "SELECT COUNT(DISTINCT child_id) AS total
              FROM bookings
              WHERE hospital_id = '$hospital_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_children = $data['total'];


   
    $query = "SELECT COUNT(*) AS total
              FROM vaccination_records
              INNER JOIN bookings
              ON vaccination_records.booking_id = bookings.id
              WHERE bookings.hospital_id = '$hospital_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_records = $data['total'];


    $query = "SELECT SUM(available_quantity) AS total
              FROM hospital_vaccines
              WHERE hospital_id = '$hospital_id'";

    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_array($result);
    $total_stock = $data['total'];

    if ($total_stock == NULL) {
        $total_stock = 0;
    }


    $upcoming_query = "SELECT bookings.*,
                       children.child_name,
                       vaccines.vaccine_name

                       FROM bookings

                       INNER JOIN children
                       ON bookings.child_id = children.id

                       INNER JOIN vaccines
                       ON bookings.vaccine_id = vaccines.id

                       WHERE bookings.hospital_id = '$hospital_id'
                       AND bookings.status = 'approved'
                       AND bookings.appointment_date >= NOW()

                       ORDER BY bookings.appointment_date ASC
                       LIMIT 5";

    $upcoming_result = mysqli_query($conn, $upcoming_query);

}



else {
    header("Location: login.php");
    exit();
}


include('base/header.php');

?>


<div class="vax-workspace-grid">

    <div class="vax-main-column">


       

        <section class="vax-welcome-banner">

            <div class="vax-welcome-kicker">

                <?php if ($role == 'admin') { ?>

                    Welcome Back, Administrator

                <?php } elseif ($role == 'parent') { ?>

                    Welcome Back, Parent

                <?php } else { ?>

                    Welcome Back, Hospital

                <?php } ?>

            </div>


            <h2 class="vax-welcome-title">
                VAXORA Vaccine Management System
            </h2>


            <p class="vax-welcome-desc">

                <?php if ($role == 'admin') { ?>

                    Manage parents, children, hospitals, vaccines and vaccination activities.

                <?php } elseif ($role == 'parent') { ?>

                    Manage your children, book vaccinations and track their vaccination history.

                <?php } else { ?>

                    Manage your hospital bookings, vaccine inventory and vaccination records.

                <?php } ?>

            </p>


            <div class="vax-welcome-bar">

                <?php if ($role == 'admin') { ?>

                    <span>
                        <strong><?php echo $active_hospitals; ?></strong>
                        Active Hospitals
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $pending_bookings; ?></strong>
                        Pending Requests
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $total_children; ?></strong>
                        Total Children
                    </span>


                <?php } elseif ($role == 'parent') { ?>

                    <span>
                        <strong><?php echo $total_children; ?></strong>
                        My Children
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $pending_bookings; ?></strong>
                        Pending Requests
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $completed_bookings; ?></strong>
                        Completed Vaccinations
                    </span>


                <?php } else { ?>

                    <span>
                        <strong><?php echo $pending_bookings; ?></strong>
                        Pending Requests
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $approved_bookings; ?></strong>
                        Approved Bookings
                    </span>

                    <span>•</span>

                    <span>
                        <strong><?php echo $total_stock; ?></strong>
                        Available Stock
                    </span>

                <?php } ?>

            </div>

        </section>


      

        <section class="vax-kpi-grid">


            <?php if ($role == 'admin') { ?>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Total Children</div>
                    <div class="vax-kpi-value"><?php echo $total_children; ?></div>
                    <div class="vax-kpi-meta">Registered Children</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Total Parents</div>
                    <div class="vax-kpi-value"><?php echo $total_parents; ?></div>
                    <div class="vax-kpi-meta">Registered Parents</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Registered Hospitals</div>
                    <div class="vax-kpi-value"><?php echo $total_hospitals; ?></div>
                    <div class="vax-kpi-meta"><?php echo $active_hospitals; ?> Active Hospitals</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Available Vaccines</div>
                    <div class="vax-kpi-value"><?php echo $total_vaccines; ?></div>
                    <div class="vax-kpi-meta">Active Vaccines</div>
                </div>


            <?php } elseif ($role == 'parent') { ?>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">My Children</div>
                    <div class="vax-kpi-value"><?php echo $total_children; ?></div>
                    <div class="vax-kpi-meta">Registered Children</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Total Bookings</div>
                    <div class="vax-kpi-value"><?php echo $total_bookings; ?></div>
                    <div class="vax-kpi-meta">My Booking Requests</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Pending Requests</div>
                    <div class="vax-kpi-value"><?php echo $pending_bookings; ?></div>
                    <div class="vax-kpi-meta">Waiting for Approval</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Completed Vaccinations</div>
                    <div class="vax-kpi-value"><?php echo $completed_bookings; ?></div>
                    <div class="vax-kpi-meta">Completed Bookings</div>
                </div>


            <?php } else { ?>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Total Children</div>
                    <div class="vax-kpi-value"><?php echo $total_children; ?></div>
                    <div class="vax-kpi-meta">Children with Bookings</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Total Bookings</div>
                    <div class="vax-kpi-value"><?php echo $total_bookings; ?></div>
                    <div class="vax-kpi-meta">My Hospital Bookings</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Pending Requests</div>
                    <div class="vax-kpi-value"><?php echo $pending_bookings; ?></div>
                    <div class="vax-kpi-meta">Waiting for Approval</div>
                </div>


                <div class="vax-kpi-card">
                    <div class="vax-kpi-label">Vaccination Records</div>
                    <div class="vax-kpi-value"><?php echo $total_records; ?></div>
                    <div class="vax-kpi-meta">Completed Records</div>
                </div>


            <?php } ?>


        </section>


       

        <div class="card mt-4">

            <div class="card-body p-4">

                <h5 class="card-title fw-semibold mb-4">

                    <?php if ($role == 'admin') { ?>

                        System Booking Overview

                    <?php } elseif ($role == 'parent') { ?>

                        My Vaccination Overview

                    <?php } else { ?>

                        Hospital Booking Overview

                    <?php } ?>

                </h5>


                <div class="row g-4">


                    <div class="col-md-3 col-6">
                        <div class="border rounded p-3">
                            <div class="text-muted fs-3">Total Bookings</div>
                            <h3 class="mb-0"><?php echo $total_bookings; ?></h3>
                        </div>
                    </div>


                    <div class="col-md-3 col-6">
                        <div class="border rounded p-3">
                            <div class="text-muted fs-3">Pending</div>
                            <h3 class="mb-0 text-warning"><?php echo $pending_bookings; ?></h3>
                        </div>
                    </div>


                    <div class="col-md-3 col-6">
                        <div class="border rounded p-3">
                            <div class="text-muted fs-3">Approved</div>
                            <h3 class="mb-0 text-primary"><?php echo $approved_bookings; ?></h3>
                        </div>
                    </div>


                    <div class="col-md-3 col-6">
                        <div class="border rounded p-3">
                            <div class="text-muted fs-3">Completed</div>
                            <h3 class="mb-0 text-success"><?php echo $completed_bookings; ?></h3>
                        </div>
                    </div>


                </div>

            </div>

        </div>


      

        <div class="card mt-4">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <h5 class="card-title fw-semibold mb-0">
                        Upcoming Vaccinations
                    </h5>

                    <?php if ($role == 'admin') { ?>

                        <a href="vaccination_dates.php" class="btn btn-primary btn-sm">
                            View All
                        </a>

                    <?php } elseif ($role == 'parent') { ?>

                        <a href="vaccination_dates.php" class="btn btn-primary btn-sm">
                            Book Vaccination
                        </a>

                    <?php } else { ?>

                        <a href="parents_requests.php" class="btn btn-primary btn-sm">
                            View Requests
                        </a>

                    <?php } ?>

                </div>


                <div class="table-responsive">

                    <table class="table text-nowrap align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Child Name</th>
                                <th>Vaccine</th>

                                <?php if ($role != 'hospital') { ?>
                                    <th>Hospital</th>
                                <?php } ?>

                                <th>Appointment Date</th>
                            </tr>
                        </thead>


                        <tbody>

                            <?php if ($upcoming_result && mysqli_num_rows($upcoming_result) > 0) { ?>

                                <?php while ($appointment = mysqli_fetch_array($upcoming_result)) { ?>

                                    <tr>

                                        <td>
                                            <?php echo $appointment['child_name']; ?>
                                        </td>

                                        <td>
                                            <?php echo $appointment['vaccine_name']; ?>
                                        </td>

                                        <?php if ($role != 'hospital') { ?>
                                            <td>
                                                <?php echo $appointment['hospital_name']; ?>
                                            </td>
                                        <?php } ?>

                                        <td>
                                            <?php echo date('d M Y, h:i A', strtotime($appointment['appointment_date'])); ?>
                                        </td>

                                    </tr>

                                <?php } ?>

                            <?php } else { ?>

                                <tr>
                                    <td colspan="<?php if ($role == 'hospital') { echo '3'; } else { echo '4'; } ?>"
                                        class="text-center text-muted">

                                        No upcoming approved vaccinations.

                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


    </div>


    <!-- RIGHT PANEL -->

    <aside class="vax-right-panel">


        <?php if ($role == 'admin') { ?>


            <div class="card">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Hospital Summary
                    </h5>

                    <div class="vax-stock-item">
                        <span>Total Hospitals</span>
                        <strong><?php echo $total_hospitals; ?></strong>
                    </div>

                    <div class="vax-stock-item">
                        <span>Active Hospitals</span>
                        <strong><?php echo $active_hospitals; ?></strong>
                    </div>

                    <div class="vax-stock-item">
                        <span>Pending Hospitals</span>
                        <strong><?php echo $pending_hospitals; ?></strong>
                    </div>

                    <a href="hospitals.php" class="btn btn-primary w-100 mt-3">
                        Manage Hospitals
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Vaccine Summary
                    </h5>

                    <h2><?php echo $total_vaccines; ?></h2>

                    <p class="text-muted">Active Vaccines</p>

                    <a href="list_of_vaccines.php" class="btn btn-primary w-100">
                        View Vaccines
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Vaccination Records
                    </h5>

                    <h2><?php echo $completed_bookings; ?></h2>

                    <p class="text-muted">Completed Vaccinations</p>

                    <a href="vaccination_reports.php" class="btn btn-primary w-100">
                        View Reports
                    </a>

                </div>

            </div>


        <?php } elseif ($role == 'parent') { ?>


            <div class="card">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        My Children
                    </h5>

                    <h2><?php echo $total_children; ?></h2>

                    <p class="text-muted">
                        Children registered in your account
                    </p>

                    <a href="child_detailes.php" class="btn btn-primary w-100">
                        View Child Details
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Booking Status
                    </h5>

                    <div class="vax-stock-item">
                        <span>Pending</span>
                        <strong><?php echo $pending_bookings; ?></strong>
                    </div>

                    <div class="vax-stock-item">
                        <span>Approved</span>
                        <strong><?php echo $approved_bookings; ?></strong>
                    </div>

                    <div class="vax-stock-item">
                        <span>Completed</span>
                        <strong><?php echo $completed_bookings; ?></strong>
                    </div>

                    <a href="vaccination_reports.php" class="btn btn-primary w-100 mt-3">
                        Vaccination Reports
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Available Vaccines
                    </h5>

                    <p class="text-muted">
                        Check the available vaccines before booking.
                    </p>

                    <a href="list_of_vaccines.php" class="btn btn-primary w-100">
                        View Vaccines
                    </a>

                </div>

            </div>


        <?php } else { ?>


            <div class="card">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Vaccine Inventory
                    </h5>

                    <h2><?php echo $total_stock; ?></h2>

                    <p class="text-muted">
                        Total available vaccine doses
                    </p>

                    <a href="manage_hospital_vaccines.php" class="btn btn-primary w-100">
                        Manage Inventory
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Parent Requests
                    </h5>

                    <h2><?php echo $pending_bookings; ?></h2>

                    <p class="text-muted">
                        Requests waiting for your approval
                    </p>

                    <a href="parents_requests.php" class="btn btn-primary w-100">
                        View Requests
                    </a>

                </div>

            </div>


            <div class="card mt-3">

                <div class="card-body p-4">

                    <h5 class="card-title fw-semibold mb-3">
                        Vaccination Records
                    </h5>

                    <h2><?php echo $total_records; ?></h2>

                    <p class="text-muted">
                        Records added by your hospital
                    </p>

                    <a href="vaccination_records.php" class="btn btn-primary w-100">
                        View Records
                    </a>

                </div>

            </div>


        <?php } ?>


    </aside>

</div>


<?php include('base/footer.php'); ?>
