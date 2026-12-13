
<?php
include('auth.php');
include('config/vaxora_db.php');

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];


// Parent ke bachay
if($role == 'parent'){

    $children_query = "SELECT children.*
    FROM children
    INNER JOIN parents ON children.parent_id = parents.id
    WHERE parents.user_id = '$user_id'";

}


// Admin ke tamam bachay
if($role == 'admin'){

    $children_query = "SELECT * FROM children";

}


// Hospital ke vaccinated bachay
if($role == 'hospital'){

    $hospital_query = "SELECT hospital_id
    FROM hospitals
    WHERE user_id = '$user_id'";

    $hospital_result = mysqli_query($conn, $hospital_query);
    $hospital_data = mysqli_fetch_array($hospital_result);

    $hospital_id = $hospital_data['hospital_id'];

    $children_query = "SELECT DISTINCT children.*
    FROM children
    INNER JOIN bookings ON children.id = bookings.child_id
    WHERE bookings.hospital_id = '$hospital_id'
    AND bookings.status = 'completed'";

}


$children_result = mysqli_query($conn, $children_query);

include('base/header.php');

?>

<style>

.certificate-box{
    background:#ffffff;
    color:#263238;
    border:8px double #159b82;
    padding:30px;
    font-family:Arial,sans-serif;
    width:100%;
}

.certificate-header{
    text-align:center;
    border-bottom:2px solid #159b82;
    padding-bottom:18px;
    margin-bottom:20px;
}

.certificate-logo{
    color:#159b82;
    font-size:30px;
    font-weight:bold;
    letter-spacing:4px;
}

.certificate-title{
    font-size:23px;
    font-weight:bold;
    margin-top:8px;
}

.certificate-subtitle{
    color:#777;
    font-size:13px;
}

.certificate-details{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin-bottom:20px;
}

.certificate-detail{
    background:#f5faf9;
    padding:12px;
    border-radius:6px;
}

.certificate-detail small{
    color:#777;
    display:block;
    margin-bottom:5px;
}

.certificate-detail strong{
    font-size:14px;
}

.certificate-table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

.certificate-table th{
    background:#159b82;
    color:white;
    padding:10px;
    font-size:12px;
    text-align:left;
}

.certificate-table td{
    border:1px solid #ddd;
    padding:10px;
    font-size:12px;
}

.certificate-footer{
    border-top:2px solid #159b82;
    margin-top:25px;
    padding-top:15px;
    display:flex;
    justify-content:space-between;
    font-size:12px;
}

@media(max-width:600px){
    .certificate-box{
        padding:15px;
        border-width:5px;
    }

    .certificate-title{
        font-size:17px;
    }

    .certificate-details{
        grid-template-columns:1fr;
    }
}

</style>


<div class="container-fluid">

    <div class="card w-100">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                <div>
                    <h4 class="card-title fw-semibold mb-1">
                        Vaccination Reports
                    </h4>

                    <p class="text-muted mb-0">
                        View and download child vaccination certificates.
                    </p>
                </div>

                <div class="badge bg-light-success text-success p-3">
                    <i class="ti ti-shield-check me-1"></i>
                    Official Vaccination Records
                </div>

            </div>


            <?php

            if(mysqli_num_rows($children_result) > 0){

                while($child = mysqli_fetch_array($children_result)){

                    $child_id = $child['id'];

                    // Is bachay ki completed vaccination history

                    $records_query = "SELECT
                    bookings.dose_number,
                    vaccines.vaccine_name,
                    vaccination_records.administered_date,
                    vaccination_records.batch_number,
                    vaccination_records.next_due_date,
                    vaccination_records.notes,
                    hospital_user.full_name AS hospital_name

                    FROM bookings

                    INNER JOIN vaccination_records
                    ON bookings.id = vaccination_records.booking_id

                    INNER JOIN vaccines
                    ON bookings.vaccine_id = vaccines.id

                    INNER JOIN hospitals
                    ON bookings.hospital_id = hospitals.hospital_id

                    INNER JOIN users AS hospital_user
                    ON hospitals.user_id = hospital_user.id

                    WHERE bookings.child_id = '$child_id'
                    AND bookings.status = 'completed'

                    ORDER BY vaccination_records.administered_date ASC";

                    $records_result = mysqli_query($conn, $records_query);

                    $records = array();

                    while($record = mysqli_fetch_array($records_result)){

                        $records[] = $record;

                    }

                    $total_records = count($records);

                    ?>


                    <div class="card border mb-4">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="rounded-circle bg-light-success p-3">
                                        <i class="ti ti-user text-success fs-7"></i>
                                    </div>

                                    <div>
                                        <h5 class="mb-1">
                                            <?php echo $child['child_name']; ?>
                                        </h5>

                                        <span class="text-muted fs-2">
                                            Child ID: <?php echo $child_id; ?>
                                        </span>
                                    </div>

                                </div>


                                <div class="d-flex gap-2 flex-wrap">

                                    <button type="button"
                                    class="btn btn-outline-danger rounded-2"
                                    onclick="downloadCertificate(<?php echo $child_id; ?>, 'jpeg')">

                                        <i class="ti ti-file-type-jpg me-1"></i>
                                        Download JPEG

                                    </button>


                                    <button type="button"
                                    class="btn btn-primary rounded-2"
                                    onclick="downloadCertificate(<?php echo $child_id; ?>, 'png')">

                                        <i class="ti ti-download me-1"></i>
                                        Download PNG

                                    </button>

                                </div>

                            </div>


                            <div class="row g-3 mb-4">

                                <div class="col-md-4">

                                    <div class="bg-light rounded-3 p-3">
                                        <span class="text-muted fs-2">
                                            Date of Birth
                                        </span>

                                        <h6 class="mb-0 mt-1">
                                            <?php echo date('d M Y', strtotime($child['date_of_birth'])); ?>
                                        </h6>
                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="bg-light rounded-3 p-3">
                                        <span class="text-muted fs-2">
                                            Gender
                                        </span>

                                        <h6 class="mb-0 mt-1">
                                            <?php echo ucfirst($child['gender']); ?>
                                        </h6>
                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="bg-light rounded-3 p-3">
                                        <span class="text-muted fs-2">
                                            Completed Vaccinations
                                        </span>

                                        <h6 class="mb-0 mt-1 text-success">
                                            <?php echo $total_records; ?>
                                        </h6>
                                    </div>

                                </div>

                            </div>


                            <h6 class="fw-semibold mb-3">
                                <i class="ti ti-report-medical me-1"></i>
                                Vaccination History
                            </h6>


                            <?php if($total_records > 0){ ?>

                                <div class="table-responsive">

                                    <table class="table table-bordered text-nowrap align-middle">

                                        <thead class="table-light">

                                            <tr>
                                                <th>Vaccine</th>
                                                <th>Dose</th>
                                                <th>Vaccination Date</th>
                                                <th>Hospital</th>
                                                <th>Batch Number</th>
                                                <th>Next Due Date</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php foreach($records as $record){ ?>

                                                <tr>

                                                    <td>
                                                        <?php echo $record['vaccine_name']; ?>
                                                    </td>

                                                    <td>
                                                        <?php echo $record['dose_number']; ?>
                                                    </td>

                                                    <td>
                                                        <?php echo date('d M Y', strtotime($record['administered_date'])); ?>
                                                    </td>

                                                    <td>
                                                        <?php echo $record['hospital_name']; ?>
                                                    </td>

                                                    <td>
                                                        <?php
                                                        if($record['batch_number'] != ''){
                                                            echo $record['batch_number'];
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                        ?>
                                                    </td>

                                                    <td>
                                                        <?php
                                                        if($record['next_due_date'] != ''){
                                                            echo date('d M Y', strtotime($record['next_due_date']));
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                        ?>
                                                    </td>

                                                </tr>

                                            <?php } ?>

                                        </tbody>

                                    </table>

                                </div>

                            <?php } else { ?>

                                <div class="alert alert-light border mb-0">
                                    <i class="ti ti-info-circle me-1"></i>
                                    No completed vaccination records found for this child.
                                </div>

                            <?php } ?>

                        </div>

                    </div>


                    <!-- Certificate design -->

                    <div id="certificate-<?php echo $child_id; ?>"
                    class="certificate-box"
                    style="position:absolute; left:-10000px; top:0; width:900px;">

                        <div class="certificate-header">

                            <div class="certificate-logo">
                                VAXORA
                            </div>

                            <div class="certificate-title">
                                CHILD VACCINATION CERTIFICATE
                            </div>

                            <div class="certificate-subtitle">
                                Official Digital Vaccination Record
                            </div>

                        </div>


                        <div class="certificate-details">

                            <div class="certificate-detail">

                                <small>Child Name</small>

                                <strong>
                                    <?php echo $child['child_name']; ?>
                                </strong>

                            </div>


                            <div class="certificate-detail">

                                <small>Child ID</small>

                                <strong>
                                    <?php echo $child_id; ?>
                                </strong>

                            </div>


                            <div class="certificate-detail">

                                <small>Date of Birth</small>

                                <strong>
                                    <?php echo date('d M Y', strtotime($child['date_of_birth'])); ?>
                                </strong>

                            </div>


                            <div class="certificate-detail">

                                <small>Gender</small>

                                <strong>
                                    <?php echo ucfirst($child['gender']); ?>
                                </strong>

                            </div>


                            <div class="certificate-detail">

                                <small>Blood Group</small>

                                <strong>
                                    <?php
                                    if($child['blood_group'] != ''){
                                        echo $child['blood_group'];
                                    } else {
                                        echo 'Not Provided';
                                    }
                                    ?>
                                </strong>

                            </div>


                            <div class="certificate-detail">

                                <small>Completed Vaccinations</small>

                                <strong>
                                    <?php echo $total_records; ?>
                                </strong>

                            </div>

                        </div>


                        <h3 style="color:#159b82; font-size:17px;">
                            Vaccination History
                        </h3>


                        <table class="certificate-table">

                            <thead>

                                <tr>
                                    <th>Vaccine Name</th>
                                    <th>Dose</th>
                                    <th>Administered Date</th>
                                    <th>Hospital</th>
                                    <th>Batch Number</th>
                                    <th>Next Due Date</th>
                                </tr>

                            </thead>


                            <tbody>

                                <?php if($total_records > 0){ ?>

                                    <?php foreach($records as $record){ ?>

                                        <tr>

                                            <td>
                                                <?php echo $record['vaccine_name']; ?>
                                            </td>

                                            <td>
                                                <?php echo $record['dose_number']; ?>
                                            </td>

                                            <td>
                                                <?php echo date('d M Y', strtotime($record['administered_date'])); ?>
                                            </td>

                                            <td>
                                                <?php echo $record['hospital_name']; ?>
                                            </td>

                                            <td>
                                                <?php
                                                if($record['batch_number'] != ''){
                                                    echo $record['batch_number'];
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>

                                            <td>
                                                <?php
                                                if($record['next_due_date'] != ''){
                                                    echo date('d M Y', strtotime($record['next_due_date']));
                                                } else {
                                                    echo 'N/A';
                                                }
                                                ?>
                                            </td>

                                        </tr>

                                    <?php } ?>

                                <?php } else { ?>

                                    <tr>
                                        <td colspan="6" style="text-align:center;">
                                            No completed vaccination records available.
                                        </td>
                                    </tr>

                                <?php } ?>

                            </tbody>

                        </table>


                        <div class="certificate-footer">

                            <div>
                                <strong>VAXORA Vaccine Management System</strong>
                                <br>
                                Digital Vaccination Record
                            </div>

                            <div style="text-align:right;">
                                <strong>Generated On</strong>
                                <br>
                                <?php echo date('d M Y'); ?>
                            </div>

                        </div>


                        <p style="text-align:center; color:#777; font-size:11px; margin-top:20px;">
                            This certificate contains vaccination records saved in the VAXORA system.
                        </p>

                    </div>


                    <?php

                }

            } else {

                ?>

                <div class="text-center py-5">

                    <i class="ti ti-report-search text-muted" style="font-size:55px;"></i>

                    <h5 class="mt-3">
                        No Vaccination Reports Found
                    </h5>

                    <p class="text-muted">
                        No child vaccination records are available at the moment.
                    </p>

                </div>

                <?php

            }

            ?>

        </div>

    </div>

</div>


<!-- HTML to Image Library -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>


<script>

function downloadCertificate(childId, format){

    var certificate = document.getElementById('certificate-' + childId);

    html2canvas(certificate, {
        scale: 2,
        backgroundColor: '#ffffff',
        useCORS: true
    }).then(function(canvas){

        var imageType = 'image/png';
        var extension = 'png';

        if(format == 'jpeg'){

            imageType = 'image/jpeg';
            extension = 'jpeg';

        }

        var image = canvas.toDataURL(imageType, 0.95);

        var link = document.createElement('a');

        link.href = image;
        link.download = 'VAXORA_Child_Report_' + childId + '.' + extension;

        link.click();

    });

}

</script>


<?php include('base/footer.php'); ?>
