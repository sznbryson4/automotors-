<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoMotors Admin Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
display:flex;
background:#ecf0f1;
}

.sidebar{

width:250px;
height:100vh;
background:#003366;
position:fixed;
left:0;
top:0;
padding-top:20px;

}

.sidebar h2{

color:white;
text-align:center;
margin-bottom:30px;

}

.sidebar a{

display:block;
color:white;
text-decoration:none;
padding:15px 25px;
transition:.3s;

}

.sidebar a:hover{

background:#0056b3;

}

.main{

margin-left:250px;
width:calc(100% - 250px);
padding:30px;

}

.header{

display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;

}

.header h1{

color:#003366;

}

.cards{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;

}

.card{

background:white;
padding:25px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.15);

}

.card h2{

color:#003366;
font-size:35px;

}

.card p{

margin-top:10px;
font-size:18px;

}

.quick{

margin-top:40px;

}

table{

width:100%;
border-collapse:collapse;
background:white;
margin-top:20px;

}

table th{

background:#003366;
color:white;
padding:15px;

}

table td{

padding:15px;
border-bottom:1px solid #ddd;

}

button{

padding:8px 15px;
background:#003366;
color:white;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{

background:#0056b3;

}

</style>

</head>

<body>

<div class="sidebar">

<h2>🚗 AutoMotors</h2>

<a href="#">🏠 Dashboard</a>

<a href="add_vehicle.php">🚘 Add Vehicle</a>

<a href="view_vehicles.php">📋 View Vehicles</a>

<a href="#">👥 Customers</a>

<a href="#">📅 Bookings</a>

<a href="#">💳 Finance Requests</a>

<a href="#">📈 Reports</a>

<a href="#">⚙ Settings</a>

<a href="login.php">🚪 Logout</a>

</div>

<div class="main">

<div class="header">

<h1>Admin Dashboard</h1>

<h3>Welcome, Administrator</h3>

</div>

<div class="cards">

<div class="card">

<h2>25</h2>

<p>Total Vehicles</p>

</div>

<div class="card">

<h2>18</h2>

<p>Available Cars</p>

</div>

<div class="card">

<h2>4</h2>

<p>Booked Cars</p>

</div>

<div class="card">

<h2>3</h2>

<p>Sold Cars</p>

</div>

</div>

<div class="quick">

<h2>Recent Vehicle Listings</h2>

<table>

<tr>

<th>Vehicle</th>

<th>Brand</th>

<th>Price</th>

<th>Status</th>

</tr>

<tr>

<td>Prado TX</td>

<td>Toyota</td>

<td>Ksh 6,500,000</td>

<td>Available</td>

</tr>

<tr>

<td>BMW X5</td>

<td>BMW</td>

<td>Ksh 8,900,000</td>

<td>Booked</td>

</tr>

<tr>

<td>Mercedes C200</td>

<td>Mercedes</td>

<td>Ksh 7,800,000</td>

<td>Available</td>

</tr>

</table>

</div>

</div>

</body>

</html>