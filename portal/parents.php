
<?php
include('auth.php');
include('config/vaxora_db.php');



// Activate / Deactivate Parent
if (isset($_GET['action']) && isset($_GET['id'])) {

    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'deactivate') {

        $update = "UPDATE users 
                   SET status = 'inactive' 
                   WHERE id = (
                       SELECT user_id FROM parents WHERE id = '$id'
                   )";

        mysqli_query($conn, $update);

    } elseif ($action == 'activate') {

        $update = "UPDATE users 
                   SET status = 'active' 
                   WHERE id = (
                       SELECT user_id FROM parents WHERE id = '$id'
                   )";

        mysqli_query($conn, $update);
    }

    header("Location: parents.php");
    exit();
}


// Total Parents
$total_query = "SELECT COUNT(*) AS total FROM parents";
$total_result = mysqli_query($conn, $total_query);
$total_parents = mysqli_fetch_array($total_result);


// Active Parents
$active_query = "SELECT COUNT(*) AS total
                 FROM parents
                 INNER JOIN users ON parents.user_id = users.id
                 WHERE users.status = 'active'";

$active_result = mysqli_query($conn, $active_query);
$active_parents = mysqli_fetch_array($active_result);


// Inactive Parents
$inactive_query = "SELECT COUNT(*) AS total
                   FROM parents
                   INNER JOIN users ON parents.user_id = users.id
                   WHERE users.status = 'inactive'";

$inactive_result = mysqli_query($conn, $inactive_query);
$inactive_parents = mysqli_fetch_array($inactive_result);


// Total Children
$children_query = "SELECT COUNT(*) AS total FROM children";
$children_result = mysqli_query($conn, $children_query);
$total_children = mysqli_fetch_array($children_result);


// Parents List
$parents_query = "SELECT 
                    parents.*,
                    users.full_name,
                    users.email,
                    users.status,
                    COUNT(children.id) AS children_count

                  FROM parents

                  LEFT JOIN users
                  ON parents.user_id = users.id

                  LEFT JOIN children
                  ON parents.id = children.parent_id

                  GROUP BY parents.id

                  ORDER BY parents.id DESC";

$parents_result = mysqli_query($conn, $parents_query);


include('base/header.php');

?>

<div class="card w-100">
    <div class="card-body p-4">

        <h4 class="mb-4">Parents Management</h4>


        <!-- Statistics -->

        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="text-muted">Total Parents</h6>
                        <h3><?php echo $total_parents['total']; ?></h3>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="text-muted">Active Parents</h6>
                        <h3 class="text-success">
                            <?php echo $active_parents['total']; ?>
                        </h3>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="text-muted">Inactive Parents</h6>
                        <h3 class="text-danger">
                            <?php echo $inactive_parents['total']; ?>
                        </h3>
                    </div>
                </div>
            </div>


            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body">
                        <h6 class="text-muted">Total Children</h6>
                        <h3><?php echo $total_children['total']; ?></h3>
                    </div>
                </div>
            </div>

        </div>


        <!-- Parents Table -->

        <div class="table-responsive">

            <table class="table text-nowrap align-middle mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Parent Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Children</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (mysqli_num_rows($parents_result) > 0) { ?>

                        <?php while ($parent = mysqli_fetch_array($parents_result)) { ?>

                            <tr>

                                <td>
                                    <?php echo $parent['id']; ?>
                                </td>


                                <td>
                                    <?php
                                    if (!empty($parent['full_name'])) {
                                        echo $parent['full_name'];
                                    } else {
                                        echo "User account missing";
                                    }
                                    ?>
                                </td>


                                <td>
                                    <?php
                                    if (!empty($parent['email'])) {
                                        echo $parent['email'];
                                    } else {
                                        echo "N/A";
                                    }
                                    ?>
                                </td>


                                <td>
                                    <?php echo $parent['phone']; ?>
                                </td>


                                <td>
                                    <span class="badge bg-light-primary text-primary">
                                        <?php echo $parent['children_count']; ?> Children
                                    </span>
                                </td>


                                <td>

                                    <?php if ($parent['status'] == 'active') { ?>

                                        <span class="badge bg-light-success text-success">
                                            Active
                                        </span>

                                    <?php } else { ?>

                                        <span class="badge bg-light-danger text-danger">
                                            Inactive
                                        </span>

                                    <?php } ?>

                                </td>


                                <td>

                                    <div class="d-flex gap-2">

                                        <!-- View Button -->

                                        <a href="view_parent.php?id=<?php echo $parent['id']; ?>"
                                           class="btn btn-primary btn-sm">

                                            <i class="ti ti-eye"></i>
                                            View

                                        </a>


                                        <!-- Activate / Deactivate -->

                                        <?php if ($parent['status'] == 'active') { ?>

                                            <a href="parents.php?action=deactivate&id=<?php echo $parent['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to deactivate this parent?')">

                                                <i class="ti ti-user-off"></i>
                                                Deactivate

                                            </a>

                                        <?php } else { ?>

                                            <a href="parents.php?action=activate&id=<?php echo $parent['id']; ?>"
                                               class="btn btn-success btn-sm"
                                               onclick="return confirm('Are you sure you want to activate this parent?')">

                                                <i class="ti ti-user-check"></i>
                                                Activate

                                            </a>

                                        <?php } ?>

                                    </div>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No parents found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>
</div>


<?php include('base/footer.php'); ?>
