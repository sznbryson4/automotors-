<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vehicle Details | AutoMotors</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f5f5f5;
}

header{
background:#003366;
color:white;
display:flex;
justify-content:space-between;
padding:20px 40px;
align-items:center;
}

.logo{
font-size:28px;
font-weight:bold;
}

nav a{
color:white;
margin-left:20px;
text-decoration:none;
font-weight:bold;
}

nav a:hover{
color:gold;
}

.container{
width:90%;
margin:40px auto;
display:flex;
gap:40px;
flex-wrap:wrap;
}

.image{
flex:1;
}

.image img{
width:100%;
border-radius:10px;
}

.details{
flex:1;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);
}

.price{
font-size:35px;
color:red;
margin:20px 0;
font-weight:bold;
}

.status{
display:inline-block;
padding:8px 20px;
background:green;
color:white;
border-radius:5px;
margin-bottom:20px;
}

table{
width:100%;
margin-top:20px;
}

table td{
padding:10px;
border-bottom:1px solid #ddd;
}

.buttons{
margin-top:30px;
}

.btn{
display:inline-block;
padding:15px 25px;
background:#003366;
color:white;
text-decoration:none;
border-radius:5px;
margin-right:15px;
}

.btn:hover{
background:#0056b3;
}

footer{
margin-top:50px;
background:#003366;
color:white;
text-align:center;
padding:20px;
}

</style>

</head>

<body>

<header>

<div class="logo">🚗 AutoMotors</div>

<nav>

<a href="index.php">Home</a>
<a href="vehicles.php">Vehicles</a>
<a href="contact.php">Contact</a>

</nav>

</header>

<div class="container">

<div class="image">

<img src="https://images.unsplash.com/photo-1555215695-3004980ad54e">

</div>

<div class="details">

<h1>Toyota Prado TX</h1>

<div class="price">
Ksh 6,500,000
</div>

<div class="status">
Available
</div>

<p>

The Toyota Prado TX is a premium SUV suitable for family,
business and off-road adventures.

</p>

<table>

<tr>
<td><strong>Brand</strong></td>
<td>Toyota</td>
</tr>

<tr>
<td><strong>Year</strong></td>
<td>2022</td>
</tr>

<tr>
<td><strong>Transmission</strong></td>
<td>Automatic</td>
</tr>

<tr>
<td><strong>Fuel</strong></td>
<td>Diesel</td>
</tr>

<tr>
<td><strong>Mileage</strong></td>
<td>18,000 KM</td>
</tr>

<tr>
<td><strong>Color</strong></td>
<td>Black</td>
</tr>

<tr>
<td><strong>Engine</strong></td>
<td>2800cc</td>
</tr>

</table>

<div class="buttons">

<a href="contact.php" class="btn">
Contact Dealer
</a>

<a href="booking.php" class="btn">
Book Test Drive
</a>

</div>

</div>

</div>

<footer>

<h3>AutoMotors Kenya</h3>

<p>
Quality Vehicles • Trusted Service • Affordable Prices
</p>

</footer>

</body>
</html>