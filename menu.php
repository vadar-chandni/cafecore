<?php
include("connection.php");

$data = mysqli_query($conn,"SELECT * FROM products");?>
</div>
<!DOCTYPE html>
<html>

<head>
<title>CafeCore Menu</title>

<style>
body{
font-family:Arial;
background:#f5f5f5;
}

h1{
text-align:center;
}

.menu{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:20px;
padding:30px;
}

.card{
background:white;
padding:15px;
text-align:center;
border-radius:10px;}

img{
width:100%;
height:180px;
object-fit:cover;}

button{
background:brown;
color:white;
padding:10px;
border:none;}

</style>
</head>

<body>

<h1>☕ CafeCore Menu</h1>

<a href="order.php?product=<?php echo urlencode($row['name']); ?>">
    <button>Add</button>
</a>
    
<div class="menu">
<div class="card">
<img src="images/coffee.jpg">
<h3>Espresso</h3>
<p>₹100</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/cappuccino.jpg">
<h3>Cappuccino</h3>
<p>₹120</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/latte.jpg">
<h3>Latte</h3>
<p>₹280</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/coldcoffee.jpg">
<h3>coldcoffee</h3>
<p>₹250</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/burger.jpg">
<h3>Burger</h3>
<p>₹180</p>
<button>Add</button>
</div>


<div class="card">
<img src="images/pizza.jpg">
<h3>Pizza</h3>
<p>₹250</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/Fries.jpg">
<h3>Fries</h3>
<p>₹200</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/brownie.jpg">
<h3>Brownie</h3>
<p>₹130</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/cake.jpg">
<h3>Cake</h3>
<p>₹150</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/shake.jpg">
<h3>Shake</h3>
<p>₹210</p>
<button>Add</button>
</div>

<div class="card">
<img src="images/mojito.jpg">
<h3>mojito</h3>
<p>₹110</p>
<button>Add</button>
</div>

</div>

</body>
</html>

<div class="menu">

<?php while($row=mysqli_fetch_assoc($data)) { ?>
    <div class="card">
        <img src="images/<?php echo $row['image']; ?>">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <button>Add</button>
    </div>
<?php } ?>
