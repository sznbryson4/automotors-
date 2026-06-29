<?php
include("db.php");

$result = mysqli_query($conn, "SELECT * FROM vehicles");
?>

<!DOCTYPE html>
<html>
<head>

<title>View Vehicles</title>

<style>

body{
font-family:Arial;
background:#f4f4f4;
margin:20px;
}

h1{
text-align:center;
color:#003366;
}

table{
width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;
}

th{
background:#003366;
color:white;
padding:15px;
}

td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

tr:nth-child(even){
background:#f9f9f9;
}

a{
text-decoration:none;
padding:8px 15px;
border-radius:5px;
color:white;
}

.edit{
background:green;
}

.delete{
background:red;
}

.add{
background:#003366;
padding:12px 20px;
display:inline-block;
margin-bottom:20px;
}

</style>

</head>

<body>

<h1>AutoMotors Vehicle Management</h1>

<a href="add_vehicle.php" class="add">
+ Add New Vehicle
</a>

<table>

<tr>

<th>ID</th>
<th>Vehicle</th>
<th>Brand</th>
<th>Model</th>
<th>Year</th>
<th>Price</th>
<th>Color</th>
<th>Transmission</th>
<th>Fuel</th>
<th>Action</th>

</tr>

<?php

while($row=mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['vehicle_name']; ?></td>

<td><?php echo $row['brand']; ?></td>

<td><?php echo $row['model']; ?></td>

<td><?php echo $row['year']; ?></td>

<td>Ksh <?php echo number_format($row['price']); ?></td>

<td><?php echo $row['color']; ?></td>

<td><?php echo $row['transmission']; ?></td>

<td><?php echo $row['fuel_type']; ?></td>

<td>

<a class="edit" href="edit_vehicle.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_vehicle.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this vehicle?');">
Delete
</a>

</td>

</tr>

<?php

}

?>

</table>

</body>
</html>