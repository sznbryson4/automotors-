<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact AutoMotors</title>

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
padding:60px;
text-align:center;
}

.container{

width:90%;

margin:40px auto;

display:flex;

gap:40px;

flex-wrap:wrap;

}

.info{

flex:1;

background:white;

padding:30px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.2);

}

.form{

flex:1;

background:white;

padding:30px;

border-radius:10px;

box-shadow:0 0 10px rgba(0,0,0,.2);

}

input,textarea{

width:100%;

padding:12px;

margin:10px 0;

border:1px solid #ccc;

border-radius:5px;

}

textarea{

height:150px;

resize:none;

}

button{

width:100%;

padding:15px;

background:#003366;

color:white;

border:none;

font-size:18px;

cursor:pointer;

border-radius:5px;

}

button:hover{

background:#0056b3;

}

.map{

margin-top:20px;

width:100%;

height:250px;

background:#ddd;

display:flex;

justify-content:center;

align-items:center;

font-size:20px;

color:#555;

border-radius:10px;

}

footer{

margin-top:40px;

background:#003366;

color:white;

text-align:center;

padding:20px;

}

</style>

</head>

<body>

<header>

<div class="logo">

🚗 AutoMotors

</div>

<nav>

<a href="index.php">Home</a>

<a href="about.php">About</a>

<a href="vehicles.php">Vehicles</a>

<a href="contact.php">Contact</a>

<a href="login.php">Admin</a>

</nav>

</header>

<div class="banner">

<h1>Contact AutoMotors</h1>

<p>We would love to hear from you.</p>

</div>

<div class="container">

<div class="info">

<h2>Contact Information</h2>

<br>

<p><strong>📍 Location:</strong> Nairobi, Kenya</p>

<br>

<p><strong>📞 Phone:</strong> +254 710 877 605</p>

<br>

<p><strong>📧 Email:</strong> info@automotors.co.ke</p>

<br>

<p><strong>🕒 Working Hours:</strong></p>

<p>Monday - Friday : 8:00 AM - 6:00 PM</p>

<p>Saturday : 9:00 AM - 4:00 PM</p>

<div class="map">

Google Map Location

</div>

</div>

<div class="form">

<h2>Send Message</h2>

<form>

<input type="text" placeholder="Full Name" required>

<input type="email" placeholder="Email Address" required>

<input type="text" placeholder="Phone Number">

<textarea placeholder="Write your message"></textarea>

<button>

Send Message

</button>

</form>

</div>

</div>

<footer>

© 2026 AutoMotors Kenya | All Rights Reserved

</footer>

</body>

</html>