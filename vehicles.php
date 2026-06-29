<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Vehicles - AutoMotors</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f4f4;
}

header{
background:#003366;
color:white;
padding:20px 50px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
font-size:30px;
font-weight:bold;
}

nav a{
color:white;
text-decoration:none;
margin-left:20px;
font-weight:bold;
}

nav a:hover{
color:gold;
}

.banner{
background:#00509e;
color:white;
padding:50px;
text-align:center;
}

.search{
text-align:center;
margin:30px;
}

.search input{
width:300px;
padding:10px;
}

.search button{
padding:10px 20px;
background:#003366;
color:white;
border:none;
cursor:pointer;
}

.container{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:25px;
padding:20px;
}

.card{
width:320px;
background:white;
border-radius:10px;
overflow:hidden;
box-shadow:0 0 10px rgba(0,0,0,.2);
}

.card img{
width:100%;
height:220px;
object-fit:cover;
}

.details{
padding:20px;
}

.details h3{
color:#003366;
}

.price{
color:red;
font-size:22px;
font-weight:bold;
margin:10px 0;
}

.status{
display:inline-block;
background:green;
color:white;
padding:6px 12px;
border-radius:5px;
margin-bottom:15px;
}

.btn{
display:block;
text-align:center;
padding:12px;
background:#003366;
color:white;
text-decoration:none;
border-radius:5px;
}

.btn:hover{
background:#0056b3;
}

footer{
background:#003366;
color:white;
text-align:center;
padding:20px;
margin-top:40px;
}

</style>

</head>

<body>

<header>

<div class="logo">🚗 AutoMotors</div>

<nav>

<a href="index.php">Home</a>
<a href="about.php">About</a>
<a href="vehicles.php">Vehicles</a>
<a href="contact.php">Contact</a>
<a href="login.php">Admin</a>

</nav>

</header>

<div class="banner">

<h1>Available Vehicles</h1>

<p>Choose your dream car today.</p>

</div>

<div class="search">

<input type="text" placeholder="Search vehicle...">

<button>Search</button>

</div>

<div class="container">

<div class="card">

<img src="https://images.unsplash.com/photo-1555215695-3004980ad54e">

<div class="details">

<h3>Toyota Prado TX</h3>

<p>Year: 2022</p>

<p>Transmission: Automatic</p>

<p>Fuel: Diesel</p>

<div class="price">Ksh 6,500,000</div>

<div class="status">Available</div>

<a href="#" class="btn">View Details</a>

</div>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7">

<div class="details">

<h3>BMW X5</h3>

<p>Year: 2023</p>

<p>Transmission: Automatic</p>

<p>Fuel: Petrol</p>

<div class="price">Ksh 8,900,000</div>

<div class="status">Available</div>

<a href="#" class="btn">View Details</a>

</div>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1502877338535-766e1452684a">

<div class="details">

<h3>Mercedes C200</h3>

<p>Year: 2021</p>

<p>Transmission: Automatic</p>

<p>Fuel: Petrol</p>

<div class="price">Ksh 7,800,000</div>

<div class="status">Booked</div>

<a href="#" class="btn">View Details</a>

</div>

</div>

</div>

<footer>

<p>© 2026 AutoMotors Kenya | Quality Cars, Trusted Service</p>

</footer>

</body>
</html>