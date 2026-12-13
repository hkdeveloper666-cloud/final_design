
<?php

include('auth.php');

include('config/vaxora_db.php');

if(isset($_POST['change_status'])){

    $id = $_POST['id'];
    $status = $_POST['status'];

    if($status == 'active'){
        $new_status = 'inactive';
    }
    else{
        $new_status = 'active';
    }

    $query = "UPDATE vaccines SET status = '$new_status'
    WHERE id = '$id'";

    $result = mysqli_query($conn, $query);

    if($result){
        header("Location: list_of_vaccines.php");
        exit();
    }

}

?>
