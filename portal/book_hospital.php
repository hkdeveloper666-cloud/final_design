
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

$error_message = "";


/* AJAX: Get hospital vaccines */

if(isset($_GET['get_vaccines'])){

    $hospital_id = (int)$_GET['hospital_id'];

    $vaccine_query = "SELECT vaccines.id, vaccines.vaccine_name

                      FROM hospital_vaccines

                      INNER JOIN vaccines
                      ON hospital_vaccines.vaccine_id = vaccines.id

                      INNER JOIN hospitals
                      ON hospital_vaccines.hospital_id = hospitals.hospital_id

                      INNER JOIN users
                      ON hospitals.user_id = users.id

                      WHERE hospital_vaccines.hospital_id = '$hospital_id'

                      AND hospital_vaccines.available_quantity > 0

                      AND vaccines.status = 'active'

                      AND hospitals.approval_status = 'approved'

                      AND users.status = 'active'";

    $vaccine_result = mysqli_query($conn, $vaccine_query);

    $vaccines = array();

    while($vaccine = mysqli_fetch_array($vaccine_result)){

        $vaccines[] = $vaccine;

    }

    header('Content-Type: application/json');

    echo json_encode($vaccines);

    exit();

}


/* Booking submit */

if(isset($_POST['book_appointment'])){

    $child_id = (int)$_POST['child_id'];

    $hospital_id = (int)$_POST['hospital_id'];

    $vaccine_id = (int)$_POST['vaccine_id'];

    $appointment_date = $_POST['appointment_date'];

    $appointment_date = str_replace('T', ' ', $appointment_date);


    /* Check child belongs to parent */

    $child_check = "SELECT * FROM children

                    WHERE id = '$child_id'

                    AND parent_id = '$parent_id'";

    $child_result = mysqli_query($conn, $child_check);


    /* Check hospital */

    $hospital_check = "SELECT hospitals.hospital_id

                       FROM hospitals

                       INNER JOIN users

                       ON hospitals.user_id = users.id

                       WHERE hospitals.hospital_id = '$hospital_id'

                       AND hospitals.approval_status = 'approved'

                       AND users.status = 'active'";

    $hospital_result = mysqli_query($conn, $hospital_check);


    /* Check vaccine belongs to selected hospital */

    $vaccine_check = "SELECT hospital_vaccines.id

                      FROM hospital_vaccines

                      INNER JOIN vaccines

                      ON hospital_vaccines.vaccine_id = vaccines.id

                      WHERE hospital_vaccines.hospital_id = '$hospital_id'

                      AND hospital_vaccines.vaccine_id = '$vaccine_id'

                      AND hospital_vaccines.available_quantity > 0

                      AND vaccines.status = 'active'";

    $vaccine_result = mysqli_query($conn, $vaccine_check);


    if(mysqli_num_rows($child_result) == 0){

        $error_message = "Please select your own child!";

    }

    elseif(mysqli_num_rows($hospital_result) == 0){

        $error_message = "Selected hospital is not available!";

    }

    elseif(mysqli_num_rows($vaccine_result) == 0){

        $error_message = "This vaccine is not available at selected hospital!";

    }

    elseif(strtotime($appointment_date) <= time()){

        $error_message = "Please select a future appointment date and time!";

    }

    else{

        /* Save booking */

        $insert_query = "INSERT INTO bookings

                        (child_id, hospital_id, vaccine_id, appointment_date, status)

                        VALUES

                        ('$child_id', '$hospital_id', '$vaccine_id', '$appointment_date', 'pending')";

        $insert_result = mysqli_query($conn, $insert_query);


        if($insert_result){

            header("Location: vaccination_dates.php?success=1");

            exit();

        }

        else{

            $error_message = "Appointment request submit nahi hui!";

        }

    }

}


/* Parent children */

$children_query = "SELECT * FROM children

                   WHERE parent_id = '$parent_id'";

$children_result = mysqli_query($conn, $children_query);


/* Approved hospitals */

$hospitals_query = "SELECT hospitals.hospital_id, users.full_name

                    FROM hospitals

                    INNER JOIN users

                    ON hospitals.user_id = users.id

                    WHERE hospitals.approval_status = 'approved'

                    AND users.status = 'active'";

$hospitals_result = mysqli_query($conn, $hospitals_query);







?>

<?php include('base/header.php'); ?>


<div class="card w-100">

    <div class="card-body p-4">

        <h4 class="card-title mb-2">Book Vaccination Appointment</h4>

        <p class="text-muted mb-4">
            Select your child, hospital, vaccine and appointment date.
        </p>


        <!-- Success Message -->

        <?php

        if(isset($_GET['success'])){

            echo '<div class="alert alert-success auto-hide-alert">

                    <i class="ti ti-check-circle me-2"></i>

                    Your booking request has been submitted successfully!
                    Your request is pending for approval.

                  </div>';

        }


        /* Error Message */

        if($error_message != ""){

            echo '<div class="alert alert-danger auto-hide-alert">

                    <i class="ti ti-alert-circle me-2"></i>';

            echo $error_message;

            echo '</div>';

        }

        ?>


        <form method="POST">

            <div class="row g-3">


                <!-- Child -->

                <div class="col-md-6">

                    <label class="form-label">Select Child</label>

                    <select name="child_id" class="form-select" required>

                        <option value="">Choose Child</option>

                        <?php

                        while($child = mysqli_fetch_array($children_result)){

                        ?>

                            <option value="<?php echo $child['id']; ?>">

                                <?php echo $child['child_name']; ?>

                            </option>

                        <?php

                        }

                        ?>

                    </select>

                </div>


                <!-- Hospital -->

                <div class="col-md-6">

                    <label class="form-label">Select Hospital</label>

                    <select name="hospital_id" id="hospital_id" class="form-select" required>

                        <option value="">Choose Hospital</option>

                        <?php

                        while($hospital = mysqli_fetch_array($hospitals_result)){

                        ?>

                            <option value="<?php echo $hospital['hospital_id']; ?>">

                                <?php echo $hospital['full_name']; ?>

                            </option>

                        <?php

                        }

                        ?>

                    </select>

                </div>


                <!-- Vaccine -->

                <div class="col-md-6">

                    <label class="form-label">Select Vaccine</label>

                    <select name="vaccine_id" id="vaccine_id" class="form-select" required>

                        <option value="">First Select Hospital</option>

                    </select>

                    <small class="text-muted" id="vaccine_message">

                        Please select a hospital first.

                    </small>

                </div>


                <!-- Appointment Date -->

                <div class="col-md-6">

                    <label class="form-label">Appointment Date & Time</label>

                    <input

                        type="datetime-local"

                        name="appointment_date"

                        class="form-control"

                        min="<?php echo date('Y-m-d\TH:i'); ?>"

                        required

                    >

                </div>


                <!-- Submit -->

                <div class="col-12 mt-4">

                    <button type="submit"

                            name="book_appointment"

                            class="btn btn-primary">

                        <i class="ti ti-calendar-check me-1"></i>

                        Book Appointment

                    </button>

                </div>


            </div>

        </form>




</div>


    </div>

</div>


<!-- Hospital Change JavaScript -->

<script>

document.getElementById('hospital_id').addEventListener('change', function(){

    var hospital_id = this.value;

    var vaccine_select = document.getElementById('vaccine_id');

    var vaccine_message = document.getElementById('vaccine_message');


    vaccine_select.innerHTML = '<option value="">Loading vaccines...</option>';

    vaccine_select.disabled = true;


    if(hospital_id == ""){

        vaccine_select.innerHTML = '<option value="">First Select Hospital</option>';

        vaccine_message.innerHTML = 'Please select a hospital first.';

        vaccine_select.disabled = false;

        return;

    }


    fetch('vaccination_dates.php?get_vaccines=1&hospital_id=' + hospital_id)

    .then(response => response.json())

    .then(data => {

        vaccine_select.innerHTML = '<option value="">Choose Vaccine</option>';


        if(data.length > 0){

            data.forEach(function(vaccine){

                var option = document.createElement('option');

                option.value = vaccine.id;

                option.text = vaccine.vaccine_name;

                vaccine_select.appendChild(option);

            });

            vaccine_message.innerHTML = 'Available vaccines at selected hospital.';

        }

        else{

            vaccine_select.innerHTML = '<option value="">No Vaccine Available</option>';

            vaccine_message.innerHTML = 'This hospital has no available vaccines.';

        }

        vaccine_select.disabled = false;

    })

    .catch(function(error){

        vaccine_select.innerHTML = '<option value="">Unable to load vaccines</option>';

        vaccine_message.innerHTML = 'Please refresh the page and try again.';

        vaccine_select.disabled = false;

    });

});

</script>


<!-- Alert 3 seconds baad hide -->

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
