<?php
include("db.php");

if(isset($_POST['save'])){

    $vehicle_name = $_POST['vehicle_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $transmission = $_POST['transmission'];
    $fuel_type = $_POST['fuel_type'];

    $sql = "INSERT INTO vehicles
    (vehicle_name,brand,model,year,price,color,transmission,fuel_type)

    VALUES

    ('$vehicle_name','$brand','$model','$year','$price','$color','$transmission','$fuel_type')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Vehicle Added Successfully');</script>";
    }else{
        echo "Error : ".mysqli_error($conn);
    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Vehicle</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
}

.container{

width:600px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;

}

input{

width:100%;
padding:12px;
margin:10px 0;

}

button{

width:100%;
padding:15px;
background:#003366;
color:white;
border:none;
cursor:pointer;

}

</style>

</head>

<body>

<div class="container">

<h2>Add Vehicle</h2>

<form method="POST">

<input type="text" name="vehicle_name" placeholder="Vehicle Name" required>

<input type="text" name="brand" placeholder="Brand" required>

<input type="text" name="model" placeholder="Model" required>

<input type="number" name="year" placeholder="Year" required>

<input type="number" name="price" placeholder="Price" required>

<input type="text" name="color" placeholder="Color">

<input type="text" name="transmission" placeholder="Transmission">

<input type="text" name="fuel_type" placeholder="Fuel Type">

<button name="save">

Save Vehicle

</button>

</form>

</div>

</body>
</html>