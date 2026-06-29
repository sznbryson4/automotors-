<?php
include("db.php");

// Get vehicle ID
$id = $_GET['id'];

// Fetch vehicle details
$result = mysqli_query($conn, "SELECT * FROM vehicles WHERE id=$id");
$row = mysqli_fetch_assoc($result);

// Update vehicle
if(isset($_POST['update'])){

    $vehicle_name = $_POST['vehicle_name'];
    $brand = $_POST['brand'];
    $model = $_POST['model'];
    $year = $_POST['year'];
    $price = $_POST['price'];
    $color = $_POST['color'];
    $transmission = $_POST['transmission'];
    $fuel_type = $_POST['fuel_type'];

    $sql = "UPDATE vehicles SET

    vehicle_name='$vehicle_name',
    brand='$brand',
    model='$model',
    year='$year',
    price='$price',
    color='$color',
    transmission='$transmission',
    fuel_type='$fuel_type'

    WHERE id=$id";

    if(mysqli_query($conn,$sql)){

        header("Location:view_vehicles.php");
        exit();

    }else{

        echo "Error : ".mysqli_error($conn);

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Vehicle</title>

<style>

body{

font-family:Arial;
background:#f4f4f4;

}

.container{

width:600px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);

}

h2{

text-align:center;
color:#003366;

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
font-size:18px;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Vehicle</h2>

<form method="POST">

<input type="text" name="vehicle_name" value="<?php echo $row['vehicle_name']; ?>">

<input type="text" name="brand" value="<?php echo $row['brand']; ?>">

<input type="text" name="model" value="<?php echo $row['model']; ?>">

<input type="number" name="year" value="<?php echo $row['year']; ?>">

<input type="number" name="price" value="<?php echo $row['price']; ?>">

<input type="text" name="color" value="<?php echo $row['color']; ?>">

<input type="text" name="transmission" value="<?php echo $row['transmission']; ?>">

<input type="text" name="fuel_type" value="<?php echo $row['fuel_type']; ?>">

<button name="update">

Update Vehicle

</button>

</form>

</div>

</body>

</html>