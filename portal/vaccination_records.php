
<?php
include('auth.php');
include('config/vaxora_db.php');

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];





// Current hospital ki ID

$hospital_query = "SELECT hospital_id
FROM hospitals
WHERE user_id = '$user_id'";

$hospital_result = mysqli_query($conn, $hospital_query);
$hospital_data = mysqli_fetch_array($hospital_result);

if(!$hospital_data){
    die("Hospital not found!");
}

$hospital_id = $hospital_data['hospital_id'];


// Vaccination record save karna

if(isset($_POST['save_record'])){

    $booking_id = $_POST['booking_id'];
    $administered_date = $_POST['administered_date'];
    $batch_number = $_POST['batch_number'];
    $next_due_date = $_POST['next_due_date'];
    $notes = $_POST['notes'];


    // Check booking current hospital ki hai aur approved hai

    $check_query = "SELECT * FROM bookings
    WHERE id = '$booking_id'
    AND hospital_id = '$hospital_id'
    AND status = 'approved'";

    $check_result = mysqli_query($conn, $check_query);


    if(mysqli_num_rows($check_result) > 0){

        // Check pehle se record to nahi bana

        $record_check = "SELECT * FROM vaccination_records
        WHERE booking_id = '$booking_id'";

        $record_result = mysqli_query($conn, $record_check);


        if(mysqli_num_rows($record_result) > 0){

            header("Location: vaccination_records.php?error=exists");
            exit();

        }


        if($administered_date == ''){

            header("Location: vaccination_records.php?error=date");
            exit();

        }


        // Vaccination record insert

        $insert_query = "INSERT INTO vaccination_records
        (booking_id, administered_date, batch_number, next_due_date, administered_by, notes)

        VALUES

        ('$booking_id', '$administered_date', '$batch_number',
        NULLIF('$next_due_date',''), '$user_id', '$notes')";


        $insert_result = mysqli_query($conn, $insert_query);


        if($insert_result){

            // Booking completed karna

            $update_query = "UPDATE bookings
            SET status = 'completed'
            WHERE id = '$booking_id'
            AND hospital_id = '$hospital_id'";

            mysqli_query($conn, $update_query);

            header("Location: vaccination_records.php?success=1");
            exit();

        } else {

            $error_message = "Vaccination record save nahi hua!";

        }

    } else {

        header("Location: vaccination_records.php?error=booking");
        exit();

    }

}


include('base/header.php');

?>


<div class="container-fluid">

    <div class="card w-100">

        <div class="card-body p-4">


            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                <div>
                    <h4 class="card-title fw-semibold mb-1">
                        Vaccination Records
                    </h4>

                    <p class="text-muted mb-0">
                        Record vaccinations administered to children.
                    </p>
                </div>

                <div class="badge bg-light-success text-success p-3">
                    <i class="ti ti-shield-check me-1"></i>
                    Hospital Panel
                </div>

            </div>


            <?php if(isset($_GET['success'])){ ?>

                <div class="alert alert-success auto-hide-alert">
                    <i class="ti ti-check-circle me-2"></i>
                    Vaccination record saved successfully!
                </div>

            <?php } ?>


            <?php if(isset($_GET['error'])){ ?>

                <div class="alert alert-danger auto-hide-alert">

                    <?php

                    if($_GET['error'] == 'exists'){
                        echo "Is booking ka vaccination record pehle se mojood hai!";
                    }

                    if($_GET['error'] == 'date'){
                        echo "Please vaccination date enter karein!";
                    }

                    if($_GET['error'] == 'booking'){
                        echo "Booking available nahi hai ya approved nahi hai!";
                    }

                    ?>

                </div>

            <?php } ?>


            <?php if(isset($error_message)){ ?>

                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>

            <?php } ?>


            <!-- Add Vaccination Record Form -->

            <div class="card border mb-4">

                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-1">
                        <i class="ti ti-plus me-1"></i>
                        Add Vaccination Record
                    </h5>

                    <p class="text-muted mb-4">
                        Select an approved booking and enter vaccination details.
                    </p>


                    <form method="POST">


                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Select Approved Booking
                            </label>

                            <select name="booking_id" class="form-select" required>

                                <option value="">Choose Booking</option>


                                <?php

                                $booking_query = "SELECT
                                bookings.id,
                                bookings.dose_number,
                                bookings.appointment_date,
                                children.child_name,
                                vaccines.vaccine_name

                                FROM bookings

                                INNER JOIN children
                                ON bookings.child_id = children.id

                                INNER JOIN vaccines
                                ON bookings.vaccine_id = vaccines.id

                                WHERE bookings.hospital_id = '$hospital_id'
                                AND bookings.status = 'approved'

                                ORDER BY bookings.appointment_date ASC";

                                $booking_result = mysqli_query($conn, $booking_query);


                                while($booking = mysqli_fetch_array($booking_result)){

                                ?>

                                    <option value="<?php echo $booking['id']; ?>">

                                        <?php
                                        echo $booking['child_name'];
                                        echo " - ";
                                        echo $booking['vaccine_name'];
                                        echo " - Dose ";
                                        echo $booking['dose_number'];
                                        echo " - ";
                                        echo date('d M Y', strtotime($booking['appointment_date']));
                                        ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Administered Date
                                </label>

                                <input type="date"
                                name="administered_date"
                                class="form-control"
                                max="<?php echo date('Y-m-d'); ?>"
                                required>

                            </div>


                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Batch Number
                                </label>

                                <input type="text"
                                name="batch_number"
                                class="form-control"
                                placeholder="Enter vaccine batch number">

                            </div>


                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Next Due Date
                                </label>

                                <input type="date"
                                name="next_due_date"
                                class="form-control"
                                min="<?php echo date('Y-m-d'); ?>">

                            </div>


                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Administered By
                                </label>

                                <input type="text"
                                class="form-control"
                                value="<?php echo $_SESSION['user_id']; ?>"
                                readonly>

                                <small class="text-muted">
                                    Your hospital user ID
                                </small>

                            </div>


                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    Notes
                                </label>

                                <textarea name="notes"
                                class="form-control"
                                rows="3"
                                placeholder="Enter any additional vaccination details..."></textarea>

                            </div>

                        </div>


                        <div class="d-flex justify-content-end mt-4">

                            <button type="submit"
                            name="save_record"
                            class="btn btn-primary rounded-2 px-4">

                                <i class="ti ti-device-floppy me-1"></i>
                                Save Vaccination Record

                            </button>

                        </div>


                    </form>

                </div>

            </div>



            <!-- Completed Vaccination Records -->

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h5 class="fw-semibold mb-1">
                        Completed Vaccinations
                    </h5>

                    <p class="text-muted mb-0">
                        Vaccination records saved by your hospital.
                    </p>
                </div>

            </div>


            <?php

            $completed_query = "SELECT

            bookings.id AS booking_id,
            bookings.dose_number,
            children.child_name,
            vaccines.vaccine_name,
            vaccination_records.administered_date,
            vaccination_records.batch_number,
            vaccination_records.next_due_date

            FROM bookings

            INNER JOIN children
            ON bookings.child_id = children.id

            INNER JOIN vaccines
            ON bookings.vaccine_id = vaccines.id

            INNER JOIN vaccination_records
            ON bookings.id = vaccination_records.booking_id

            WHERE bookings.hospital_id = '$hospital_id'
            AND bookings.status = 'completed'

            ORDER BY vaccination_records.administered_date DESC";

            $completed_result = mysqli_query($conn, $completed_query);

            ?>


            <?php if(mysqli_num_rows($completed_result) > 0){ ?>

                <div class="table-responsive">

                    <table class="table text-nowrap align-middle mb-0">

                        <thead class="text-dark fs-4">

                            <tr>
                                <th>Child Name</th>
                                <th>Vaccine</th>
                                <th>Dose</th>
                                <th>Administered Date</th>
                                <th>Batch Number</th>
                                <th>Next Due Date</th>
                                <th>Status</th>
                            </tr>

                        </thead>


                        <tbody>

                            <?php while($row = mysqli_fetch_array($completed_result)){ ?>

                                <tr>

                                    <td>
                                        <h6 class="fw-semibold mb-0">
                                            <?php echo $row['child_name']; ?>
                                        </h6>
                                    </td>


                                    <td>
                                        <?php echo $row['vaccine_name']; ?>
                                    </td>


                                    <td>
                                        Dose <?php echo $row['dose_number']; ?>
                                    </td>


                                    <td>
                                        <?php echo date('d M Y', strtotime($row['administered_date'])); ?>
                                    </td>


                                    <td>
                                        <?php
                                        if($row['batch_number'] != ''){
                                            echo $row['batch_number'];
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>


                                    <td>
                                        <?php
                                        if($row['next_due_date'] != ''){
                                            echo date('d M Y', strtotime($row['next_due_date']));
                                        } else {
                                            echo 'N/A';
                                        }
                                        ?>
                                    </td>


                                    <td>
                                        <span class="badge bg-light-success text-success">
                                            Completed
                                        </span>
                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>

            <?php } else { ?>

                <div class="text-center py-5">

                    <i class="ti ti-clipboard-list text-muted" style="font-size:50px;"></i>

                    <h5 class="mt-3">
                        No Vaccination Records Yet
                    </h5>

                    <p class="text-muted mb-0">
                        Completed vaccination records will appear here.
                    </p>

                </div>

            <?php } ?>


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
