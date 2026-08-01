<?php

include("connection.php");

$name = $_POST['name'];
$qty = (int)$_POST['qty'];
$product = $_POST['product'];

$prices=[

"Espresso"=>120,
"Cappuccino"=>150,
"Latte"=>170,
"Cold Coffee"=>180,
"Burger"=>100,
"Pizza"=>250,
"Fries"=>90,
"Brownie"=>120,
"Cake"=>140,
"Shake"=>130,
"Mojito"=>90

];

$price = $prices[$product];

$total = $price * $qty;

$order = "CF".rand(1000,9999);

$date = date("d M Y");

include("connection.php");
$sql="INSERT INTO orders

(order_id,name,product,qty,total,date)

VALUES(

'$order',
'$name',
'$product',
'$qty',
'$total',
'$date'

)";

mysqli_query($conn,$sql);

?>

<!DOCTYPE html>

<html>

<head>

<title>Order Success</title>

<style>

body{

background:#5D4037;

display:flex;

justify-content:center;

align-items:center;

height:100vh;

font-family:Arial;

}

.card{

width:500px;

background:white;

padding:35px;

border-radius:20px;

}

h1{

text-align:center;

color:brown;

}

.row{

display:flex;

justify-content:space-between;

padding:12px;

}

.total{

font-size:28px;

color:#6f4e37;

}

a{

display:block;

text-align:center;

padding:15px;

background:#6f4e37;

color:white;

text-decoration:none;

border-radius:12px;

margin-top:15px;

}

</style>

</head>

<body>

<div class="card">

<h1>

☕ Order Confirmed

</h1>

<hr>

<div class="row">

<span>Order ID</span>

<span>

<?php echo $order; ?>

</span>

</div>


<div class="row">

<span>Customer</span>

<span>

<?php echo $name; ?>

</span>

</div>


<div class="row">

<span>Product</span>

<span>

<?php echo $product; ?>

</span>

</div>


<div class="row">

<span>Quantity</span>

<span>

<?php echo $qty; ?>

</span>

</div>


<div class="row">

<span>Date</span>

<span>

<?php echo $date; ?>

</span>

</div>


<hr>


<div class="row total">

<span>

Total

</span>

<span>

₹<?php echo $total; ?>

</span>

</div>

<a href="order.php">

Order Again

</a>

<br>

<a href="index.php">

Back To Home

</a>

</div>

</body>

</html>