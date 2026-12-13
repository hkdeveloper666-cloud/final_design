
<?php
include('auth.php');
include('config/vaxora_db.php');


/* Parent ID */

$user_id = $_SESSION['user_id'];

$parent_query = "SELECT id FROM parents WHERE user_id = '$user_id'";

$parent_result = mysqli_query($conn, $parent_query);

$parent = mysqli_fetch_array($parent_result);


if(!$parent){

    echo "Parent record not found!";
    exit();

}


$parent_id = $parent['id'];


/* Upcoming Vaccination Dates */

$upcoming_query = "SELECT

                   bookings.id,
                   bookings.appointment_date,
                   bookings.status,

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

                   AND bookings.appointment_date >= NOW()

                   AND bookings.status IN ('pending', 'approved')

                   ORDER BY bookings.appointment_date ASC";

$upcoming_result = mysqli_query($conn, $upcoming_query);


?>

<?php include('base/header.php'); ?>


<!-- Upcoming Vaccination Card -->

<div class="card w-100">

    <div class="card-body p-4">


        <!-- Heading -->

        <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">

            <div>

                <h4 class="card-title mb-2">

                    <i class="ti ti-calendar-event me-1"></i>

                    Upcoming Vaccination Dates

                </h4>

                <p class="text-muted mb-0">

                    View your children's booked vaccination appointments.

                </p>

            </div>


            <span class="badge bg-primary">

                <?php echo mysqli_num_rows($upcoming_result); ?> Upcoming

            </span>

        </div>


        <hr class="my-4">


        <!-- Appointments Table -->

        <div class="table-responsive">

            <table class="table text-nowrap align-middle mb-0">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Child Name</th>

                        <th>Vaccine Name</th>

                        <th>Hospital</th>

                        <th>Appointment Date</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    <?php

                    if(mysqli_num_rows($upcoming_result) > 0){

                        $count = 1;

                        while($booking = mysqli_fetch_array($upcoming_result)){

                    ?>

                        <tr>

                            <td>

                                <?php echo $count; ?>

                            </td>


                            <td>

                                <strong>

                                    <?php echo $booking['child_name']; ?>

                                </strong>

                            </td>


                            <td>

                                <i class="ti ti-vaccine me-1"></i>

                                <?php echo $booking['vaccine_name']; ?>

                            </td>


                            <td>

                                <i class="ti ti-building-hospital me-1"></i>

                                <?php echo $booking['hospital_name']; ?>

                            </td>


                            <td>

                                <i class="ti ti-calendar me-1"></i>

                                <?php

                                echo date(

                                    'd M Y',

                                    strtotime($booking['appointment_date'])

                                );

                                ?>

                                <br>

                                <small class="text-muted">

                                    <i class="ti ti-clock me-1"></i>

                                    <?php

                                    echo date(

                                        'h:i A',

                                        strtotime($booking['appointment_date'])

                                    );

                                    ?>

                                </small>

                            </td>


                            <td>

                                <?php

                                if($booking['status'] == 'pending'){

                                    echo '<span class="badge bg-warning text-dark">

                                            Pending Approval

                                          </span>';

                                }

                                elseif($booking['status'] == 'approved'){

                                    echo '<span class="badge bg-success">

                                            Confirmed

                                          </span>';

                                }

                                ?>

                            </td>

                        </tr>


                    <?php

                            $count++;

                        }

                    }

                    else{

                    ?>

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i class="ti ti-calendar-off fs-8 text-muted"></i>

                                <h6 class="mt-3 mb-1">

                                    No Upcoming Vaccinations

                                </h6>

                                <p class="text-muted mb-0">

                                    You don't have any upcoming booked appointments.

                                </p>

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


<?php include('base/footer.php'); ?>
