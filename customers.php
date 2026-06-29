<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Management | AutoMotors</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
display:flex;
background:#f4f6f9;
}

.sidebar{
width:250px;
height:100vh;
background:#003366;
position:fixed;
padding-top:20px;
}

.sidebar h2{
color:white;
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:block;
padding:15px 20px;
color:white;
text-decoration:none;
}

.sidebar a:hover{
background:#0056b3;
}

.main{
margin-left:250px;
padding:30px;
width:100%;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.header h1{
color:#003366;
}

.search{
margin-bottom:20px;
}

.search input{
padding:10px;
width:300px;
border:1px solid #ccc;
border-radius:5px;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 0 10px rgba(0,0,0,.1);
}

table th{
background:#003366;
color:white;
padding:15px;
}

table td{
padding:15px;
border-bottom:1px solid #ddd;
text-align:center;
}

.edit{
background:#28a745;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
}

.delete{
background:#dc3545;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:5px;
}

.edit:hover{
background:#218838;
}

.delete:hover{
background:#c82333;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>🚗 AutoMotors</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="view_vehicles.php">🚘 Vehicles</a>
<a href="customers.php">👥 Customers</a>
<a href="#">📅 Bookings</a>
<a href="#">💰 Finance</a>
<a href="#">📈 Reports</a>
<a href="#">⚙ Settings</a>
<a href="login.php">🚪 Logout</a>

</div>

<div class="main">

<div class="header">

<h1>Customer Management</h1>

</div>

<div class="search">

<input type="text" placeholder="Search Customer...">

</div>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Registered</th>
<th>Status</th>
<th>Action</th>

</tr>

<tr>

<td>1</td>
<td>Bryson Irungu</td>
<td>0710877605</td>
<td>bryson@example.com</td>
<td>24 June 2026</td>
<td>Active</td>

<td>

<a href="#" class="edit">Edit</a>

<a href="#" class="delete">Delete</a>

</td>

</tr>

<tr>

<td>2</td>
<td>John Mwangi</td>
<td>0722000000</td>
<td>john@gmail.com</td>
<td>25 June 2026</td>
<td>Active</td>

<td>

<a href="#" class="edit">Edit</a>

<a href="#" class="delete">Delete</a>

</td>

</tr>

<tr>

<td>3</td>
<td>Mary Wanjiku</td>
<td>0733000000</td>
<td>mary@gmail.com</td>
<td>27 June 2026</td>
<td>Pending</td>

<td>

<a href="#" class="edit">Edit</a>

<a href="#" class="delete">Delete</a>

</td>

</tr>

</table>

</div>

</body>
</html>