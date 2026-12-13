

<?php
include('auth.php');
include('config/vaxora_db.php');

$id = $_GET['id'];

$query = "SELECT * FROM vaccines WHERE id = '$id'";

$result = mysqli_query($conn, $query);

$vaccine = mysqli_fetch_array($result);

if(isset($_POST['update_vaccine'])){

   extract($_POST);

    $query = "UPDATE vaccines SET
    vaccine_name = '$vaccine_name',
    description = '$description',
    recommended_age = '$recommended_age',
    doses_required = '$doses_required'
    WHERE id = '$id'";

    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: list_of_vaccines.php?updated=1");
        exit();
    }
    else{
        echo "Vaccine update nahi hui!";
    }

}

?>





<?php
include('base/header.php');
?>


<div class="container-fluid">
  <div class="row justify-content-center">

    <div class="col-12 col-md-9 col-lg-7 col-xl-6">

      <div class="card w-100">
        <div class="card-body p-4">

          <!-- Heading -->
          <div class="text-center mb-4">
            <div class="mb-2">
              <i class="ti ti-edit text-primary" style="font-size: 32px;"></i>
            </div>

            <h4 class="fw-semibold mb-1">
              Edit Vaccine
            </h4>

            <p class="text-muted mb-0">
              Update the existing vaccine information
            </p>
          </div>

          <form method="POST">

            <!-- Hidden ID -->
            <input type="hidden" name="vaccine_id" value="1">

            <!-- Vaccine Name -->
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Vaccine Name
              </label>

              <input type="text"
                name="vaccine_name"
                class="form-control"
                value="<?php  echo $vaccine['vaccine_name']; ?>"
                required>
            </div>

            <!-- Description -->
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Description
              </label>

              <textarea name="description"
                class="form-control"
                rows="2"><?php  echo $vaccine['description']; ?></textarea>
            </div>

            <!-- Recommended Age -->
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Recommended Age
              </label>

              <input type="text"
                name="recommended_age"
                class="form-control"
                value="<?php  echo $vaccine['recommended_age']; ?>"
                required>
            </div>

            <!-- Doses Required -->
            <div class="mb-3">
              <label class="form-label fw-semibold">
                Doses Required
              </label>

              <input type="number"
                name="doses_required"
                class="form-control"
                value="<?php  echo $vaccine['doses_required']; ?>"
                min="1"
                required>
            </div>

            <!-- Status -->
            <div class="mb-4">
              <label class="form-label fw-semibold">
                Vaccine Status
              </label>

              <select name="status" class="form-select" required>
                <option value="<?php  echo $vaccine['status']; ?>" selected>Active</option>
                <option value="inactive">Inactive</option>
              </select>

            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-center gap-2">

              <button type="submit"
                name="update_vaccine"
                class="btn btn-primary px-4">
                <i class="ti ti-device-floppy me-1"></i>
                Update Vaccine
              </button>

              <a href="list_of_vaccines.php"
                class="btn btn-light px-4">
                Cancel
              </a>

            </div>

          </form>

        </div>
      </div>

    </div>
  </div>
</div>





<?php
include('base/footer.php');
?>