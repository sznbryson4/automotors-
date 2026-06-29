<?php
include("db.php");

// Check if ID exists
if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "DELETE FROM vehicles WHERE id=$id";

    if(mysqli_query($conn, $sql)){

        header("Location:view_vehicles.php");
        exit();

    }else{

        echo "Error deleting vehicle: " . mysqli_error($conn);

    }

}else{

    echo "No vehicle selected.";

}
?>