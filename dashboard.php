<?php

include("connection.php");

$p=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM products")
);

$o=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM orders")
);

$u=mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM register_user")
);

?>

<?php

include("database/db.php");

$product=
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM products"
));

$category=
mysqli_num_rows(
mysqli_query(
$conn,
"SELECT * FROM category"
));

?>

<!DOCTYPE html>

<html>

<head>

<title>CafeCore Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:#f5f0ea;

}

nav{

background:#6F4E37;

color:white;

padding:20px;

font-size:30px;

font-weight:bold;

}

.cards{

display:grid;

grid-template-columns:

repeat(
auto-fit,
minmax(260px,1fr)
);

gap:25px;

padding:40px;

}

.card{

background:white;

padding:40px;

border-radius:15px;

text-align:center;

box-shadow:

0 5px 15px rgba(0,0,0,.1);

}

.card h1{

font-size:50px;

color:#6F4E37;

}

.card p{

font-size:20px;

margin-top:10px;

}

.buttons{

padding:0 40px 40px;

}

.buttons a{

display:inline-block;

margin:10px;

padding:14px 25px;

background:#6F4E37;

color:white;

text-decoration:none;

border-radius:10px;

}

.buttons a:hover{

background:#563a29;

}

</style>

</head>

<body>

<nav>

☕ CafeCore Dashboard

</nav>

<div class="cards">

<div class="card">

<h1><?= $category ?></h1>

<p>

Total Categories

</p>

</div>

<div class="card">

<h1>

<?= $product ?>

</h1>

<p>

Total Products

</p>

</div>

</div>

<div class="buttons">

<a href="categories/add_category.php">Add Category</a>
<a href="categories/view_category.php">View Category</a>
<a href="products/add_product.php">Add Product</a>
<a href="products/view_product.php">View Product</a>
<a href="index.php">Home</a>
<a href="logout.php">Logout</a>

</div>

</body>

</html>

