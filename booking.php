<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book a Test Drive | AutoMotors</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, sans-serif;
}

body{
background:#f4f4f4;
}

header{
background:#003366;
padding:20px 50px;
display:flex;
justify-content:space-between;
align-items:center;
}

.logo{
color:white;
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
text-align:center;
padding:60px;
}

.container{
width:60%;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,.2);
}

h2{
text-align:center;
color:#003366;
margin-bottom:20px;
}

input, select, textarea{
width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
font-size:16px;
}

button{
width:100%;
padding:15px;
background:#003366;
color:white;
border:none;
font-size:18px;
border-radius:5px;
cursor:pointer;
}

button:hover{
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
<a href="vehicles.php">Vehicles</a>
<a href="contact.php">Contact</a>
<a href="login.php">Admin</a>
</nav>

</header>

<div class="banner">

<h1>Book a Test Drive</h1>

<p>Experience your dream car before buying.</p>

</div>

<div class="container">

<h2>Test Drive Booking Form</h2>

<form>

<input type="text" placeholder="Full Name" required>

<input type="email" placeholder="Email Address" required>

<input type="text" placeholder="Phone Number" required>

<select required>

<option>Select Vehicle</option>

<option>Toyota Prado TX</option>

<option>BMW X5</option>

<option>Mercedes C200</option>

<option>Mazda CX-5</option>

<option>Subaru Forester</option>

</select>

<input type="date" required>

<input type="time" required>

<textarea placeholder="Additional Notes"></textarea>

<button>

Book Test Drive

</button>

</form>

</div>

<footer>

<p>© 2026 AutoMotors Kenya | Book Your Dream Car Today</p>

</footer>

</body>

</html>