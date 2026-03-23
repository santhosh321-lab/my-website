<?php
include("db.php");

if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT * FROM users WHERE username='$username' AND password='$password' AND status=1";

$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
header("Location: dashboard.php");
}
else
{
echo "Invalid Login";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Library Login</title>

<style>

body{
background:#fff5e6;
font-family:Arial;
}

.login-box{
width:350px;
margin:120px auto;
padding:30px;
background:white;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
text-align:center;
color:#ff6600;
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:orange;
border:none;
color:white;
font-size:16px;
border-radius:5px;
}

button:hover{
background:#ff9933;
}

</style>
</head>

<body>

<div class="login-box">

<h2>Library Login</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit" name="login">Login</button>

</form>

</div>

</body>
</html>