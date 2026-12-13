
<?php
include('auth.php');

include('config/vaxora_db.php');


$user_id = $_SESSION['user_id'];

$hospital_query = "SELECT hospital_id FROM hospitals
                   WHERE user_id = '$user_id'";

$hospital_result = mysqli_query($conn, $hospital_query);
$hospital = mysqli_fetch_array($hospital_result);

if($hospital){
    $hospital_id = $hospital['hospital_id'];
} else {
    $hospital_id = 0;
}



if(isset($_POST['add_stock']) && $hospital_id > 0){

    $vaccine_id = $_POST['vaccine_id'];
    $quantity = $_POST['quantity'];

    $check_query = "SELECT id FROM vaccines
                    WHERE id = '$vaccine_id'
                    AND status = 'active'";

    $check_result = mysqli_query($conn, $check_query);

    if(mysqli_num_rows($check_result) > 0){

        $check_stock = "SELECT id FROM hospital_vaccines
                        WHERE hospital_id = '$hospital_id'
                        AND vaccine_id = '$vaccine_id'";

        $stock_result = mysqli_query($conn, $check_stock);

        if(mysqli_num_rows($stock_result) > 0){

            $update_query = "UPDATE hospital_vaccines
                             SET available_quantity = '$quantity'
                             WHERE hospital_id = '$hospital_id'
                             AND vaccine_id = '$vaccine_id'";

            mysqli_query($conn, $update_query);

        } else {

            $insert_query = "INSERT INTO hospital_vaccines
                            (hospital_id, vaccine_id, available_quantity)
                            VALUES
                            ('$hospital_id', '$vaccine_id', '$quantity')";

            mysqli_query($conn, $insert_query);
        }

        header("Location: manage_hospital_vaccines.php?saved=1");
        exit();

    } else {
        $error = "Please select an active vaccine!";
    }
}



$vaccine_query = "SELECT * FROM vaccines
                  WHERE status = 'active'";

$vaccine_result = mysqli_query($conn, $vaccine_query);



$inventory_query = "SELECT hospital_vaccines.id,
                    vaccines.vaccine_name,
                    vaccines.description,
                    vaccines.recommended_age,
                    vaccines.doses_required,
                    hospital_vaccines.available_quantity
                    FROM hospital_vaccines
                    INNER JOIN vaccines
                    ON hospital_vaccines.vaccine_id = vaccines.id
                    WHERE hospital_vaccines.hospital_id = '$hospital_id'";

$inventory_result = mysqli_query($conn, $inventory_query);



$total_query = "SELECT COUNT(*) AS total
                FROM hospital_vaccines
                WHERE hospital_id = '$hospital_id'";

$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_array($total_result);

$quantity_query = "SELECT SUM(available_quantity) AS total
                   FROM hospital_vaccines
                   WHERE hospital_id = '$hospital_id'";

$quantity_result = mysqli_query($conn, $quantity_query);
$quantity_row = mysqli_fetch_array($quantity_result);

?>

<?php include('base/header.php'); ?>


<div class="card w-100">
<div class="card-body p-4">

    <div class="mb-4">
        <h5 class="card-title fw-semibold mb-1">
            Manage Hospital Vaccines
        </h5>

        <p class="text-muted mb-0">
            Add vaccines and manage your available stock
        </p>
    </div>


    <?php if(isset($_GET['saved'])){ ?>
        <div class="alert alert-success">
            Vaccine stock saved successfully!
        </div>
    <?php } ?>


    <?php if(isset($error)){ ?>
        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>
    <?php } ?>


    <?php if($hospital_id == 0){ ?>

        <div class="alert alert-danger">
            Hospital record not found!
        </div>

    <?php } else { ?>


   
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border mb-0">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Vaccines</p>
                    <h4 class="fw-semibold mb-0">
                        <?php echo $total_row['total']; ?>
                    </h4>
                </div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="card border mb-0">
                <div class="card-body p-3">
                    <p class="text-muted mb-1">Total Available Stock</p>
                    <h4 class="fw-semibold mb-0">
                        <?php echo $quantity_row['total'] ?? 0; ?>
                    </h4>
                </div>
            </div>
        </div>

    </div>


   
    <div class="card border mb-4">
        <div class="card-body p-4">

            <h6 class="fw-semibold mb-3">
                Add Vaccine to Your Hospital
            </h6>

            <form method="POST">

                <div class="row g-3">

                    <div class="col-md-6">

                        <label class="form-label">
                            Select Vaccine
                        </label>

                        <select name="vaccine_id"
                                class="form-select"
                                required>

                            <option value="">
                                Select Vaccine
                            </option>

                            <?php while($vaccine = mysqli_fetch_array($vaccine_result)){ ?>

                                <option value="<?php echo $vaccine['id']; ?>">
                                    <?php echo $vaccine['vaccine_name']; ?>
                                </option>

                            <?php } ?>

                        </select>

                    </div>


                    <div class="col-md-4">

                        <label class="form-label">
                            Available Quantity
                        </label>

                        <input type="number"
                               name="quantity"
                               class="form-control"
                               min="0"
                               placeholder="Enter quantity"
                               required>

                    </div>


                    <div class="col-md-2 d-flex align-items-end">

                        <button type="submit"
                                name="add_stock"
                                class="btn btn-primary w-100">

                            <i class="ti ti-plus me-1"></i>
                            Save

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>


   
    <h6 class="fw-semibold mb-3">
        Your Hospital Vaccine Stock
    </h6>


    <div class="table-responsive">

        <table class="table text-nowrap align-middle mb-0">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Vaccine Name</th>
                    <th>Description</th>
                    <th>Age Group</th>
                    <th>Total Doses</th>
                    <th>Available Quantity</th>
                    <th>Action</th>
                </tr>
            </thead>


            <tbody>

                <?php if(mysqli_num_rows($inventory_result) > 0){ ?>

                    <?php while($row = mysqli_fetch_array($inventory_result)){ ?>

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
                                    <?php echo $row['available_quantity']; ?>
                                </span>
                            </td>

                            <td>
                                <a href="edit_hospital_vaccine.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-sm btn-light text-primary">

                                    <i class="ti ti-edit">Edit</i>

                                </a>
                            </td>

                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="7" class="text-center py-4">
                            No vaccines added to your hospital yet!
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <?php } ?>

</div>
</div>


<?php include('base/footer.php'); ?>






