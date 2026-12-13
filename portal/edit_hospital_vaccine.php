
<?php
include('auth.php');
include('config/vaxora_db.php');

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'hospital'){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$hospital_query = "SELECT hospital_id FROM hospitals
                   WHERE user_id = '$user_id'";

$hospital_result = mysqli_query($conn, $hospital_query);
$hospital = mysqli_fetch_array($hospital_result);

if(!$hospital){
    echo "Hospital record not found!";
    exit();
}

$hospital_id = $hospital['hospital_id'];


// Get vaccine details
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $query = "SELECT hospital_vaccines.id,
              hospital_vaccines.available_quantity,
              vaccines.vaccine_name
              FROM hospital_vaccines
              INNER JOIN vaccines
              ON hospital_vaccines.vaccine_id = vaccines.id
              WHERE hospital_vaccines.id = '$id'
              AND hospital_vaccines.hospital_id = '$hospital_id'";

    $result = mysqli_query($conn, $query);
    $vaccine = mysqli_fetch_array($result);

    if(!$vaccine){
        echo "Vaccine not found!";
        exit();
    }

} else {
    header("Location: manage_hospital_vaccines.php");
    exit();
}


// Update quantity
if(isset($_POST['update_stock'])){

    $quantity = $_POST['quantity'];

    $update_query = "UPDATE hospital_vaccines
                     SET available_quantity = '$quantity'
                     WHERE id = '$id'
                     AND hospital_id = '$hospital_id'";

    $update_result = mysqli_query($conn, $update_query);

    if($update_result){
        header("Location: manage_hospital_vaccines.php?saved=1");
        exit();
    }
}

?>

<?php include('base/header.php'); ?>


<div class="card w-100">
<div class="card-body p-4">

    <h5 class="card-title fw-semibold mb-1">
        Edit Hospital Vaccine
    </h5>

    <p class="text-muted mb-4">
        Update your available vaccine quantity
    </p>


    <form method="POST">

        <div class="mb-3">

            <label class="form-label">
                Vaccine Name
            </label>

            <input type="text"
                   class="form-control"
                   value="<?php echo $vaccine['vaccine_name']; ?>"
                   readonly>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Available Quantity
            </label>

            <input type="number"
                   name="quantity"
                   class="form-control"
                   min="0"
                   value="<?php echo $vaccine['available_quantity']; ?>"
                   required>

        </div>


        <button type="submit"
                name="update_stock"
                class="btn btn-primary">

            Update Quantity

        </button>

        <a href="manage_hospital_vaccines.php"
           class="btn btn-light">

            Cancel

        </a>

    </form>

</div>
</div>


<?php include('base/footer.php'); ?>
