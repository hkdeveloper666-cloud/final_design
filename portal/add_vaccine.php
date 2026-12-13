<?php
include('auth.php');

include('config/vaxora_db.php');

if(isset($_POST['add_vaccine'])){

    extract($_POST);

    $query = "INSERT INTO vaccines 
    (vaccine_name, description, recommended_age, doses_required)
    VALUES
    ('$vaccine_name', '$description', '$recommended_age', '$doses_required')";

    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: list_of_vaccines.php");
        exit();
    }
    else{
        echo "Vaccine add nahi hui!";
    }

}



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
              <i class="ti ti-vaccine text-primary" style="font-size: 32px;"></i>
            </div>

            <h4 class="fw-semibold mb-1">
              Add New Vaccine
            </h4>

            <p class="text-muted mb-0">
              Enter the details to register a new vaccine
            </p>
          </div>

          <form method="POST">

            <!-- Vaccine Name -->
            <div class="mb-12">
              <label class="form-label fw-semibold">
                Vaccine Name
              </label>

              <input type="text"
                name="vaccine_name"
                class="form-control"
                placeholder="Enter vaccine name"
                required>
            </div>

            <!-- Description -->
            <div class="mb-12">
              <label class="form-label fw-semibold">
                Description
              </label>

              <textarea name="description"
                class="form-control"
                rows="2"
                placeholder="Enter vaccine description"></textarea>
            </div>

            <!-- Recommended Age -->
            <div class="mb-12">
              <label class="form-label fw-semibold">
                Recommended Age
              </label>

              <input type="text"
                name="recommended_age"
                class="form-control"
                placeholder="e.g. Birth to 6 Months"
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
                placeholder="Enter total doses"
                min="1"
                required>
            </div>

            <!-- Status -->
            <div class="mb-4">
              <label class="form-label fw-semibold">
                Vaccine Status
              </label>

              <select name="status" class="form-select" required>
                <option value="active" selected>Active</option>
                <option value="inactive">Inactive</option>
              </select>

              <small class="text-muted">
                Inactive vaccines will not be available for new bookings.
              </small>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-center gap-2">

              <button type="submit"
                name="add_vaccine"
                class="btn btn-primary px-4">
                <i class="ti ti-plus me-1"></i>
                Add Vaccine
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