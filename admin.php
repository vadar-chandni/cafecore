<?php
session_start();
include("connection.php");

/* TOTAL ORDERS */
$o= mysqli_query($conn, "SELECT COUNT(*) as total FROM orders" );
$order= mysqli_fetch_assoc($o);

/* TOTAL PRODUCTS */
$p= mysqli_query($conn,"SELECT COUNT(*) as total FROM products" );
$product= mysqli_fetch_assoc($p);

/* TOTAL USERS */
$u= mysqli_query($conn,"SELECT COUNT(*) as total FROM register_user");
$user=mysqli_fetch_assoc($u);

/* MENU ITEMS */
$m=mysqli_query($conn,"SELECT COUNT(*) as total FROM products" );
$menu=mysqli_fetch_assoc($m);

$email="admin@gmail.com";
$password="12345";

if(isset($_POST['login'])){

if(
$_POST['email']==$email &&
$_POST['password']==$password
){

$_SESSION['admin']="Admin";

}else{
$error=" Wrong Email or Password";
}
}

if(isset($_GET['logout'])){
session_destroy();
header("Location:index.php");
exit();
}
?>

<!DOCTYPE html>
<html>

<head>

<title>CafeCore Admin</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#f6f6f6;
}

/* LOGIN */

.login{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.box{
background:white;
width:400px;
padding:40px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,.1);
}

.box h2{
text-align:center;
margin-bottom:25px;
color:#3b2417;
}

input{
width:100%;
padding:14px;
margin:10px 0;
border:1px solid #ddd;
border-radius:8px;
}

button{
width:100%;
padding:14px;
background:#3b2417;
color:white;
border:none;
border-radius:8px;
cursor:pointer;
}

button:hover{
background:#5d3b26;

}

.error{
color:red;
text-align:center;
margin-bottom:15px;

}

/* DASHBOARD */
.sidebar{
position:fixed;
left:0;
top:0;
width:240px;
height:100vh;
background:#2a1a10;
padding:25px;
}

.logo{
color:white;
font-size:28px;
margin-bottom:40px;
}

.sidebar a{
display:block;
padding:14px;
color:white;
text-decoration:none;
margin-bottom:12px;
border-radius:10px;
}

.sidebar a:hover{
background:#4b3120;
}

.main{
margin-left:240px;
padding:40px;
}

.title{
font-size:35px;
margin-bottom:30px;
}

.grid{
display:grid;
grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));
gap:25px;
}

.card{
background:white;
padding:35px;
border-radius:15px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.card p{
font-size:18px;
color:gray;
}

.card h1{
margin-top:12px;
color:#3b2417;
}

.top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:30px;
}

.user{
background:white;
padding:10px 20px;
border-radius:30px;
}

</style>

</head>

<body>

<?php if(!isset($_SESSION['admin'])){ ?>

<div class="login">

<div class="box">

<h2>☕ CafeCore Admin</h2>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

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
name="login">

LOGIN

</button>

</form>

</div>

</div>

<?php } else { ?>

<div class="sidebar">

<div class="logo">

☕ CafeCore

</div>


<a href="products.php">Products</a>
<a href="orders.php">Orders</a>
<a href="users.php">Users</a>
<a href="settings.php">Settings</a>
<a href="?logout=1"> Logout</a>



</div>

<div class="main">

<div class="top">

<div class="title">

Dashboard

</div>

<div class="user">
Welcome Admin
</div>

</div>

<div class="grid">

<div class="card">
<p>Total Orders</p>
<h1><?php echo $order['total']; ?></h1>
</div>

<div class="card">
<p>Total Products</p>
<h1><?php echo $product['total']; ?></h1>
</div>

<div class="card">
<p>Total Users</p>
<h1><?php echo $user['total']; ?></h1>
</div>

<div class="card">
<p>Menu Items</p>
<h1><?php echo $menu['total']; ?></h1>
</div>

<div class="card">
<p>Team</p>
<h1>10</h1>
</div>

</div>

</div>

<?php } ?>

</body>

</html>