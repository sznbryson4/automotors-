<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AutoMotors Kenya</title>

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
align-items:center;
padding:20px 50px;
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

.hero{
height:500px;
background:linear-gradient(rgba(0,0,0,.5),rgba(0,0,0,.5)),
url('https://images.unsplash.com/photo-1503376780353-7e6692767b70');
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
color:white;
}

.hero h1{
font-size:50px;
}

.hero p{
margin:20px 0;
font-size:20px;
}

.btn{
display:inline-block;
padding:15px 30px;
background:#ff6600;
color:white;
text-decoration:none;
border-radius:5px;
}

.section{
padding:60px;
text-align:center;
}

.cards{
display:flex;
justify-content:center;
gap:25px;
flex-wrap:wrap;
}

.card{
background:white;
width:300px;
padding:20px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);
}

.card img{
width:100%;
border-radius:10px;
}

footer{
background:#003366;
color:white;
padding:20px;
text-align:center;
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

<div class="hero">

<div>

<h1>Drive Your Dream Car Today</h1>

<p>Quality Vehicles at Affordable Prices</p>

<a href="vehicles.php" class="btn">Browse Vehicles</a>

</div>

</div>

<section class="section">

<h2>Featured Vehicles</h2>

<br>

<div class="cards">

<div class="card">

<img src="https://images.unsplash.com/photo-1555215695-3004980ad54e">

<h3>Toyota Prado</h3>

<p>Ksh 6,500,000</p>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7">

<h3>BMW X5</h3>

<p>Ksh 8,900,000</p>

</div>

<div class="card">

<img src="https://images.unsplash.com/photo-1502877338535-766e1452684a">

<h3>Mercedes C200</h3>

<p>Ksh 7,800,000</p>

</div>

</div>

</section>

<footer>

<p>© 2026 AutoMotors Kenya. All Rights Reserved.</p>

</footer>

</body>
</html>