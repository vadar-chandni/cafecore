<?php

$conn=mysqli_connect("localhost","root","","cafecore2");

if(isset($_POST["fullname"])){

$fullname=$_POST["fullname"];
$email=$_POST["email"];
$password=$_POST["password"];
$confirm=$_POST["confirm_password"];

if($password==$confirm){

$sql="INSERT INTO register_user(fullname,email,password,conform_password)

VALUES('$fullname','$email','$password','$confirm')";

mysqli_query($conn,$sql);

header("Location:index.php");

exit();

}

else{

echo "Password Not Match";

}

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<style>

body{
margin:0;
font-family:Arial;
background:#f5efe8;
display:grid;
place-items:center;
height:100vh;
}

.box{
width:320px;
background:#fff;
padding:20px;
border-radius:10px;
}

input,button{
width:90%;
padding:10px;
margin:8px 0;
}

button{
background:#6F4E37;
color:white;
border:none;
}

h2{
text-align:center;
color:#6F4E37;
}

a{
color:#6F4E37;
}

</style>
</head>

<body>

<div class="box">

<h2>Register</h2>

<form action="register.php" method="POST">

<input
type="text"
name="fullname"
placeholder="Full Name"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<input
type="password"
name="confirm_password"
placeholder="Confirm Password"
required>

<button type="submit">

Register

</button>

</form>

<center>

Already have account?

<a href="login.php">Login</a>

</center>

</div>

</body>
</html>
