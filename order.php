<?php
include 'connection.php';
?>

<?php
include 'connection.php';

$selected = "";

if(isset($_GET['product']))
{
    $selected = $_GET['product'];
}
?>

<!DOCTYPE html>
<html>

<head>

<title>CafeCore Order</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(135deg,#3e2723,#795548);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
}

.order-box{
width:500px;
background:white;
padding:40px;
border-radius:25px;
box-shadow:0 20px 50px rgba(0,0,0,.3);
}

.logo{
text-align:center;
font-size:38px;
margin-bottom:10px;
}

.title{
text-align:center;
color:#6f4e37;
margin-bottom:30px;
}

label{
display:block;
margin-top:15px;
margin-bottom:8px;
font-weight:bold;
}

input,
select{
width:100%;
padding:14px;
border-radius:12px;
border:1px solid #ddd;
font-size:16px;
}

input:focus,
select:focus{
outline:none;
border-color:#6f4e37;
}

button{
width:100%;
margin-top:30px;
padding:16px;
background:#6f4e37;
color:white;
font-size:18px;
border:none;
border-radius:15px;
cursor:pointer;
}

button:hover{
background:#4e342e;
}

.bottom{
text-align:center;
margin-top:20px;
color:gray;
}

</style>

</head>

<body>

<div class="order-box">

<div class="logo">☕</div>

<h1 class="title">CafeCore Order</h1>

<form action="order_success.php" method="POST">

<label>Customer Name</label>

<input
type="text"
name="name"
placeholder="Enter name"
required>

<label>Choose Product</label>

<select name="product" required>

<?php

$result = mysqli_query($conn,"SELECT * FROM products ORDER BY name ASC");

while($row = mysqli_fetch_assoc($result))
{
?>

<option
value="<?php echo $row['name']; ?>"
<?php if($selected == $row['name']) echo "selected"; ?>>

<?php echo $row['name']; ?> - ₹<?php echo $row['price']; ?>

</option>

<?php
}
?>

</select>

<label>Quantity</label>

<input
type="number"
name="qty"
min="1"
max="10"
required>

<button type="submit">
Place Order
</button>

</form>

<div class="bottom">
Made with ☕ by CafeCore
</div>

</div>

</body>

</html>