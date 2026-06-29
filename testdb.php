<?php

$conn = mysqli_connect("localhost", "root", "", "automotors");

if($conn){
    echo "Database Connected Successfully!";
}else{
    echo mysqli_connect_error();
}

?>