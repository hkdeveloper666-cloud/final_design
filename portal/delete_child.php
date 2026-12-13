
<?php
include('auth.php');
include('config/vaxora_db.php');

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $user_id = $_SESSION['user_id'];

    $query = "SELECT id FROM parents WHERE user_id = '$user_id'";

    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $parent = mysqli_fetch_array($result);
        $parent_id = $parent['id'];

        
        $query2 = "DELETE FROM children
                   WHERE id = '$id'
                   AND parent_id = '$parent_id'";

        $result2 = mysqli_query($conn, $query2);

        if($result2){
            header("Location: child_detailes.php?deleted=1");
            exit();
        }

    }

}

header("Location: child_detailes.php");
exit();

?>
