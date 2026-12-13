<?php
include('auth.php');
include('base/header.php');


$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if($role == 'admin'){
  
$query = "SELECT children.* , users.full_name
          FROM children 
          INNER JOIN  parents ON children.parent_id = parents.id
          INNER JOIN  users ON parents.user_id = users.id";

}
elseif($role == 'parent'){

    $query = "SELECT children.*, users.full_name
              FROM children
              INNER JOIN parents ON children.parent_id = parents.id
              INNER JOIN users ON parents.user_id = users.id
              WHERE parents.user_id = '$user_id'";




}

$result = mysqli_query($conn, $query);

if(isset($_GET['success'])){
        echo "<script>
    alert('Child added successfully!');
    window.history.replaceState(null, null, window.location.pathname);
    </script>";
}

if(isset($_GET['updated'])){
        echo "<script>
    alert('Child added successfully!');
    window.history.replaceState(null, null, window.location.pathname);
    </script>";
}

if(isset($_GET['deleted'])){
    echo "<script>
        alert('Child deleted successfully!');
        window.history.replaceState(null, null, window.location.pathname);
    </script>";
}

?>

<section class="card w-100" id="child-details">

    <div class="card-body p-4 mt-9">

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">

            <div>
                <h5 class="card-title fw-semibold mb-1">
                    Child Details
                </h5>

                <p class="text-muted fs-2 mb-0">
                    Manage and view children's information
                </p>
            </div>

            <div class="d-flex align-items-center gap-2">

                <span class="vax-pill-badge">
                    Children Records
                </span>

                <?php if($role == 'parent'){      ?>

                <a href="add_child.php" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i>
                    Add Child
                </a>

                <?php   } ?>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table text-nowrap mb-0 align-middle">

            <?php   if($role == 'parent'){ ?>

                <thead>
                    <tr>
                        <th>Child</th>
                        <th>Parent</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    
                    while($child = mysqli_fetch_array($result)){
                    
                    ?>

                    <tr>
                        <td>
                            <h6 class="fw-semibold mb-0"><?php echo $child['child_name']; ?></h6>
                            <span class="fs-2 text-muted">Child ID:<?php echo $child['id']; ?></span>
                        </td>

                        <td><?php echo $child['full_name']; ?></td>

                        <td><?php echo $child['date_of_birth']; ?></td>

                        <td><?php echo $child['gender']; ?></td>

                        <td><?php echo $child['blood_group']; ?></td>

                        <td>
                         <a href="delete_child.php?id=<?php echo $child['id']; ?>"
                                class="btn btn-sm btn-light text-danger"
                                onclick="return confirm('Are you sure you want to delete this child?')">

                                <i class="ti ti-trash"></i>

                             </a>
                            <a href="add_child.php?id=<?php echo $child['id']; ?>" class="btn btn-sm btn-light">
                                <i class="ti ti-edit">edit</i>
                            </a>
                        </td>
                        
                    </tr>

                   <?php }   } ?>

                </tbody>

                <?php if($role == 'admin'){   ?>
                <thead>
                    <tr>
                        <th>Child</th>
                        <th>Parent</th>
                        <th>Date of Birth</th>
                        <th>Gender</th>
                        <th>Blood Group</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    
                    
                    while($child = mysqli_fetch_array($result)){
                    
                    ?>

                    <tr>
                        <td>
                            <h6 class="fw-semibold mb-0"><?php echo $child['child_name']; ?></h6>
                            <span class="fs-2 text-muted">Child ID:<?php echo $child['id']; ?></span>
                        </td>

                        <td><?php echo $child['full_name']; ?></td>

                        <td><?php echo $child['date_of_birth']; ?></td>

                        <td><?php echo $child['gender']; ?></td>

                        <td><?php echo $child['blood_group']; ?></td>
                        
                    </tr>

                   <?php }   } ?>

                </tbody>

            </table>

        </div>

    </div>

</section>


<?php
include('base/footer.php');
?>


