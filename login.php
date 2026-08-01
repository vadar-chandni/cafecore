<?php

session_start();

include("connection.php");

if(isset($_POST['login'])){

$email=$_POST['email'];
$password=$_POST['password'];

$save="INSERT INTO login_user(email,password) VALUES('$email','$password')";

mysqli_query($conn,$save);

$sql="SELECT * FROM register_user WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

if(
$email=="admin@gmail.com" && $password=="12345" )
{
$_SESSION['admin']=true;
header("Location:admin.php");
}
else{
header("Location:index.php");
}

exit();

}else{

echo "<script>alert('Wrong Email Or Password')</script>";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>CafeCore Login</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f8f5f2;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.login-box{
width:350px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 0 10px #ccc;
}

h2{
text-align:center;
color:#6F4E37;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ccc;
border-radius:6px;
}

button{
width:100%;
padding:12px;
background:#6F4E37;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

button:hover{

background:#5a3c29;

}

a{
text-decoration:none;
color:#6F4E37;
}

</style>

</head>

<body>

<div class="login-box">

<h2>CafeCore Login</h2>

<form method="POST">

<input
type="email" 
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button
type="submit"
name="login">

Login

</button>

</form>

<br>
<center><a href="index.php">← Back Home</a></center>

</div>

</body>

</html>
