<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Registration | AutoMotors</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#eef2f7;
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
width:50%;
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

input{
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

.login-link{
text-align:center;
margin-top:20px;
}

.login-link a{
color:#003366;
font-weight:bold;
text-decoration:none;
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

</nav>

</header>

<div class="banner">

<h1>Create Your Account</h1>

<p>Register to book vehicles and access exclusive offers.</p>

</div>

<div class="container">

<h2>Customer Registration</h2>

<form>

<input type="text" placeholder="Full Name" required>

<input type="email" placeholder="Email Address" required>

<input type="text" placeholder="Phone Number" required>

<input type="text" placeholder="National ID Number">

<input type="password" placeholder="Create Password" required>

<input type="password" placeholder="Confirm Password" required>

<button>Create Account</button>

</form>

<div class="login-link">

Already have an account?

<a href="login.php">Login Here</a>

</div>

</div>

<footer>

<p>© 2026 AutoMotors Kenya | Customer Registration</p>

</footer>

</body>
</html>