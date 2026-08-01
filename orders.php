<?php

include("connection.php");

$data=mysqli_query(
$conn,
"SELECT * FROM orders"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Orders</title>

<style>

body{

font-family:Arial;

background:#f5f5f5;

padding:40px;

}

.box{

background:white;

padding:25px;

border-radius:15px;

}

table{

width:100%;

border-collapse:collapse;

}

th,td{

padding:15px;

border:1px solid #ddd;

text-align:center;

}

th{

background:#6f4e37;

color:white;

}

</style>

</head>

<body>

<div class="box">

<h1>

☕ CafeCore Orders

</h1>

<br>

<table>

<tr>

<th>ID</th>

<th>Order ID</th>

<th>Name</th>

<th>Product</th>

<th>Qty</th>

<th>Total</th>

<th>Date</th>

</tr>

<?php

while(
$row=
mysqli_fetch_assoc($data)
)

{

?>

<tr>

<td>

<?php
echo $row["id"];
?>

</td>

<td>

<?php
echo $row["order_id"];
?>

</td>

<td>

<?php
echo $row["name"];
?>

</td>

<td>

<?php
echo $row["product"];
?>

</td>

<td>

<?php
echo $row["qty"];
?>

</td>

<td>

₹<?php
echo $row["total"];
?>

</td>

<td>

<?php
echo $row["date"];
?>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>