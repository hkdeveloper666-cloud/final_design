
<?php
include('auth.php');
include('config/vaxora_db.php');




$user_id = $_SESSION['user_id'];


/* Hospital ID */

$hospital_query = "SELECT hospital_id
                   FROM hospitals
                   WHERE user_id = '$user_id'";

$hospital_result = mysqli_query($conn, $hospital_query);
$hospital = mysqli_fetch_array($hospital_result);

if(!$hospital){
    echo "Hospital record not found!";
    exit();
}

$hospital_id = $hospital['hospital_id'];


/* Approve or Reject */

if(isset($_POST['update_booking'])){

    $booking_id = (int)$_POST['booking_id'];
    $action = $_POST['action'];


    /* Booking details */

    $check_query = "SELECT bookings.id,
                           bookings.appointment_date,
                           bookings.dose_number,
                           children.child_name,
                           parents.phone,
                           parent_user.full_name AS parent_name,
                           vaccines.vaccine_name,
                           hospital_user.full_name AS hospital_name

                    FROM bookings

                    INNER JOIN children
                    ON bookings.child_id = children.id

                    INNER JOIN parents
                    ON children.parent_id = parents.id

                    INNER JOIN users AS parent_user
                    ON parents.user_id = parent_user.id

                    INNER JOIN vaccines
                    ON bookings.vaccine_id = vaccines.id

                    INNER JOIN hospitals
                    ON bookings.hospital_id = hospitals.hospital_id

                    INNER JOIN users AS hospital_user
                    ON hospitals.user_id = hospital_user.id

                    WHERE bookings.id = '$booking_id'
                    AND bookings.hospital_id = '$hospital_id'
                    AND bookings.status = 'pending'";

    $check_result = mysqli_query($conn, $check_query);
    $booking = mysqli_fetch_array($check_result);


    if(!$booking){

        header("Location: parents_requests.php?error=1");
        exit();

    }


    /* Approve */

    if($action == 'approve'){

        $update_query = "UPDATE bookings
                         SET status = 'approved'
                         WHERE id = '$booking_id'
                         AND hospital_id = '$hospital_id'
                         AND status = 'pending'";

        $update_result = mysqli_query($conn, $update_query);


        if($update_result){

            $message = "VAXORA - Appointment Approved\n\n";

            $message .= "Hello " . $booking['parent_name'] . ",\n\n";

            $message .= "Your vaccination appointment has been approved!\n\n";

            $message .= "Child: " . $booking['child_name'] . "\n";

            $message .= "Hospital: " . $booking['hospital_name'] . "\n";

            $message .= "Vaccine: " . $booking['vaccine_name'] . "\n";

            $message .= "Appointment Date: " . date('d M Y', strtotime($booking['appointment_date'])) . "\n";

            $message .= "Appointment Time: " . date('h:i A', strtotime($booking['appointment_date'])) . "\n";

            $message .= "Dose Number: " . $booking['dose_number'] . "\n";

            $message .= "Status: Approved\n\n";

            $message .= "Please arrive at the hospital on your appointment date.\n\n";

            $message .= "Thank you for using VAXORA.";


            /* WhatsApp number */

            $phone = preg_replace('/[^0-9]/', '', $booking['phone']);

            if(substr($phone, 0, 1) == '0'){

                $phone = '92' . substr($phone, 1);

            }
            elseif(substr($phone, 0, 2) != '92'){

                $phone = '92' . $phone;

            }

            $whatsapp_message = urlencode($message);


            if($phone != ''){

                header("Location: https://wa.me/$phone?text=$whatsapp_message");
                exit();

            }
            else{

                header("Location: parents_requests.php?approved=1");
                exit();

            }

        }
        else{

            header("Location: parents_requests.php?error=1");
            exit();

        }

    }


    /* Reject */

    elseif($action == 'reject'){

        $update_query = "UPDATE bookings
                         SET status = 'rejected'
                         WHERE id = '$booking_id'
                         AND hospital_id = '$hospital_id'
                         AND status = 'pending'";

        $update_result = mysqli_query($conn, $update_query);

        if($update_result){

            header("Location: parents_requests.php?rejected=1");
            exit();

        }
        else{

            header("Location: parents_requests.php?error=1");
            exit();

        }

    }

}


/* All hospital bookings */

$bookings_query = "SELECT bookings.id AS booking_id,
                          bookings.appointment_date,
                          bookings.dose_number,
                          bookings.status,
                          children.child_name,
                          parent_user.full_name AS parent_name,
                          parents.phone,
                          vaccines.vaccine_name

                   FROM bookings

                   INNER JOIN children
                   ON bookings.child_id = children.id

                   INNER JOIN parents
                   ON children.parent_id = parents.id

                   INNER JOIN users AS parent_user
                   ON parents.user_id = parent_user.id

                   INNER JOIN vaccines
                   ON bookings.vaccine_id = vaccines.id

                   WHERE bookings.hospital_id = '$hospital_id'

                   ORDER BY bookings.id DESC";

$bookings_result = mysqli_query($conn, $bookings_query);


?>

<?php include('base/header.php'); ?>


<div class="card w-100">

    <div class="card-body p-4">

        <div class="mb-4">

            <h4 class="card-title mb-1">
                Parents Appointment Requests
            </h4>

            <p class="text-muted mb-0">
                View and manage vaccination appointment requests.
            </p>

        </div>


        <!-- Alert Messages -->

        <?php

        if(isset($_GET['approved'])){

            echo '<div class="alert alert-success auto-hide-alert">
                    <i class="ti ti-check-circle me-2"></i>
                    Appointment approved successfully!
                  </div>';

        }

        if(isset($_GET['rejected'])){

            echo '<div class="alert alert-success auto-hide-alert">
                    <i class="ti ti-check-circle me-2"></i>
                    Appointment rejected successfully!
                  </div>';

        }

        if(isset($_GET['error'])){

            echo '<div class="alert alert-danger auto-hide-alert">
                    <i class="ti ti-alert-circle me-2"></i>
                    Booking not found or already processed!
                  </div>';

        }

        ?>


        <!-- Booking Table -->

        <div class="table-responsive">

            <table class="table text-nowrap align-middle mb-0">

                <thead>

                    <tr>

                        <th>Booking ID</th>
                        <th>Parent Name</th>
                        <th>Phone</th>
                        <th>Child Name</th>
                        <th>Vaccine</th>
                        <th>Appointment Date</th>
                        <th>Dose</th>
                        <th>Status</th>
                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if(mysqli_num_rows($bookings_result) > 0){

                        while($row = mysqli_fetch_array($bookings_result)){

                    ?>

                        <tr>

                            <td>
                                <span class="fw-semibold">
                                    #<?php echo $row['booking_id']; ?>
                                </span>
                            </td>

                            <td>
                                <?php echo $row['parent_name']; ?>
                            </td>

                            <td>
                                <?php echo $row['phone']; ?>
                            </td>

                            <td>
                                <?php echo $row['child_name']; ?>
                            </td>

                            <td>
                                <?php echo $row['vaccine_name']; ?>
                            </td>

                            <td>
                                <?php echo date('d M Y, h:i A', strtotime($row['appointment_date'])); ?>
                            </td>

                            <td>
                                <?php echo $row['dose_number']; ?>
                            </td>


                            <!-- Status -->

                            <td>

                                <?php

                                if($row['status'] == 'pending'){

                                    echo '<span class="badge rounded-pill bg-warning text-dark px-3 py-2">
                                            Pending
                                          </span>';

                                }
                                elseif($row['status'] == 'approved'){

                                    echo '<span class="badge rounded-pill bg-success px-3 py-2">
                                            Approved
                                          </span>';

                                }
                                elseif($row['status'] == 'rejected'){

                                    echo '<span class="badge rounded-pill bg-danger px-3 py-2">
                                            Rejected
                                          </span>';

                                }
                                elseif($row['status'] == 'completed'){

                                    echo '<span class="badge rounded-pill bg-primary px-3 py-2">
                                            Completed
                                          </span>';

                                }
                                else{

                                    echo '<span class="badge rounded-pill bg-secondary px-3 py-2">
                                            Cancelled
                                          </span>';

                                }

                                ?>

                            </td>


                            <!-- Action Buttons -->

                            <td>

                                <?php

                                if($row['status'] == 'pending'){

                                ?>

                                    <div class="d-flex gap-2">


                                        <!-- Approve -->

                                        <form method="POST">

                                            <input type="hidden"
                                                   name="booking_id"
                                                   value="<?php echo $row['booking_id']; ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="approve">

                                            <button type="submit"
                                                    name="update_booking"
                                                    value="1"
                                                    class="btn btn-sm btn-outline-success rounded-2"
                                                    title="Approve Booking"
                                                    onclick="return confirm('Are you sure you want to approve this booking?')">

                                                <i class="ti ti-check me-1"></i>
                                                Approve

                                            </button>

                                        </form>


                                        <!-- Reject -->

                                        <form method="POST">

                                            <input type="hidden"
                                                   name="booking_id"
                                                   value="<?php echo $row['booking_id']; ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="reject">

                                            <button type="submit"
                                                    name="update_booking"
                                                    value="1"
                                                    class="btn btn-sm btn-outline-danger rounded-2"
                                                    title="Reject Booking"
                                                    onclick="return confirm('Are you sure you want to reject this booking?')">

                                                <i class="ti ti-x me-1"></i>
                                                Reject

                                            </button>

                                        </form>

                                    </div>

                                <?php

                                }
                                else{

                                    echo '<span class="text-muted small">
                                            <i class="ti ti-check me-1"></i>
                                            No Action
                                          </span>';

                                }

                                ?>

                            </td>

                        </tr>

                    <?php

                        }

                    }
                    else{

                    ?>

                        <tr>

                            <td colspan="9" class="text-center py-4">

                                <i class="ti ti-calendar-off fs-7 d-block mb-2 text-muted"></i>

                                <span class="text-muted">
                                    No appointment requests found.
                                </span>

                            </td>

                        </tr>

                    <?php

                    }

                    ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Alerts automatically hide after 3 seconds -->

<script>

    setTimeout(function(){

        var alerts = document.querySelectorAll('.auto-hide-alert');

        alerts.forEach(function(alert){

            alert.style.transition = 'opacity 0.5s ease';

            alert.style.opacity = '0';

            setTimeout(function(){

                alert.style.display = 'none';

            }, 500);

        });

    }, 3000);

</script>


<?php include('base/footer.php'); ?>
