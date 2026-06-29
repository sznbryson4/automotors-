<!DOCTYPE html>
<html>
<head>
<title>AutoMotors Login</title>

<style>

body{
background:#0f172a;
font-family:Arial;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
margin:0;
}

.login-box{

width:350px;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,.3);

}

h2{
text-align:center;
color:#003366;
}

input{

width:100%;
padding:12px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;

}

button{

width:100%;
padding:12px;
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

<div class="login-box">

<h2>AutoMotors Admin Login</h2>

<form action="dashboard.php" method="POST">

<input
type="text"
placeholder="Username"
required>

<input
type="password"
placeholder="Password"
required>

<button>

Login

</button>

</form>

</div>

</body>

</html>