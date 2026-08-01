<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CafeCore</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
scroll-behavior:smooth;
}

body{
background:#f8f5f2;
overflow-x:hidden;
}

/* NAVBAR */

nav{
position:fixed;
top:0;
left:0;
width:100%;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 8%;
background:rgba(70,40,20,.9);
backdrop-filter:blur(8px);
z-index:1000;
}

.logo{
font-size:34px;
font-weight:bold;
color:#FFD27D;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:30px;
}

nav ul li a{
color:white;
text-decoration:none;
font-size:18px;
transition:.3s;
}

nav ul li a:hover{
color:#FFD27D;
}

/* HERO */

.hero{
min-height:100vh;
display:grid;
grid-template-columns:1fr 1fr;
align-items:center;
padding:120px 8%;
background:#f8f5f2;
}

.left h4{
color:#b57a3f;
letter-spacing:3px;
margin-bottom:10px;
}

.left h1{
font-size:70px;
color:#3e2723;
line-height:1.2;
}

.left span{
color:#d4a762;
}

.left p{
font-size:20px;
margin:30px 0;
line-height:32px;
color:#555;
}

.btn{
display:inline-block;
padding:15px 35px;
border-radius:50px;
text-decoration:none;
font-size:18px;
margin-right:15px;
transition:.3s;
}

.btn1{
background:#5a3825;
color:white;
}

.btn1:hover{
background:#3a2418;
}

.btn2{
border:2px solid #5a3825;
color:#5a3825;
}

.btn2:hover{
background:#5a3825;
color:white;
}

.right{
text-align:center;
}

.right img{
width:90%;
max-width:550px;
animation:float 4s ease-in-out infinite;
}

@keyframes float{

0%{
transform:translateY(0);
}

50%{
transform:translateY(-18px);
}

100%{
transform:translateY(0);
}

}
/* CATEGORY */

.category{
padding:90px 8%;
background:white;
}

.heading{
text-align:center;
font-size:45px;
color:#3e2723;
margin-bottom:50px;
}

.cat-box{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.cat{
background:#fff8ef;
padding:35px;
text-align:center;
border-radius:20px;
transition:.4s;
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.cat:hover{
transform:translateY(-10px);
background:#5a3825;
color:white;
}

.cat h2{
font-size:45px;
margin-bottom:15px;
}

/* ABOUT */

.about{
padding:100px 8%;
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
background:#f8f5f2;
}

.about img{
width:100%;
border-radius:25px;
}

.about h5{
color:#c28b36;
font-size:18px;
margin-bottom:10px;
}

.about h1{
font-size:50px;
color:#3e2723;
margin-bottom:20px;
}

.about p{
line-height:30px;
font-size:18px;
color:#555;
margin-bottom:20px;
}

/* COUNTER */

.counter{
background:#5a3825;
padding:70px 8%;
display:grid;
grid-template-columns:repeat(4,1fr);
text-align:center;
color:white;
}

.counter h1{
font-size:45px;
color:#FFD27D;
}

.counter p{
margin-top:10px;
font-size:18px;
}

@media(max-width:900px){

.cat-box,
.counter,
.about{
grid-template-columns:1fr;
}

.about{
text-align:center;
}

}
<!-- CATEGORY -->

/* Floating Cards */

.floating{
position:absolute;
background:white;
padding:15px 25px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,.15);
font-weight:bold;
}

.card1{
top:180px;
right:120px;
}

.card2{
bottom:120px;
right:220px;
}

@media(max-width:900px){

.hero{
grid-template-columns:1fr;
text-align:center;
}

.left h1{
font-size:45px;
}

.right{
margin-top:40px;
}

.right img{
width:100%;
}

nav{
flex-direction:column;
}

nav ul{
margin-top:15px;
flex-wrap:wrap;
justify-content:center;
}

nav ul li{
margin:10px;
}

.card1,.card2{
display:none;
}

}
/* BEST SELLER */

.best{
padding:100px 8%;
background:white;
}

.product-box{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
}

.product{
background:#fff;
border-radius:20px;
overflow:hidden;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.4s;
text-align:center;
}

.product:hover{
transform:translateY(-10px);
}

.product img{
width:100%;
height:220px;
object-fit:cover;
}

.product h3{
margin:15px 0;
font-size:24px;
color:#3e2723;
}

.price{
font-size:22px;
font-weight:bold;
color:#b57a3f;
margin-bottom:15px;
}

.product button{
background:#5a3825;
color:white;
border:none;
padding:12px 28px;
border-radius:30px;
margin-bottom:20px;
cursor:pointer;
}

/* GALLERY */

.gallery{
padding:100px 8%;
background:#f8f5f2;
}

.gallery-box{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
}

.gallery-box img{
width:100%;
height:280px;
object-fit:cover;
border-radius:20px;
transition:.4s;
}

.gallery-box img:hover{
transform:scale(1.05);
}

/* REVIEW */

.review{
padding:100px 8%;
background:white;
}

.review-box{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px;
}

.review-card{
background:#fff8ef;
padding:35px;
border-radius:20px;
box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.review-card h3{
margin-top:20px;
color:#5a3825;
}

/* FOOTER */

footer{
background:#3e2723;
color:white;
padding:70px 8%;
margin-top:50px;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:30px;
}

.footer-grid h2{
color:#FFD27D;
margin-bottom:20px;
}

.footer-grid p,
.footer-grid a{
color:#ddd;
text-decoration:none;
display:block;
margin-bottom:10px;
}

.copy{
text-align:center;
margin-top:40px;
border-top:1px solid rgba(255,255,255,.2);
padding-top:20px;
}

@media(max-width:900px){

.product-box,
.gallery-box,
.review-box,
.footer-grid{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>

<nav>

<div class="logo">
☕ CafeCore
</div>

<ul>

<li><a href="index.php">Home</a></li>

<li><a href="menu.php">Menu</a></li>

<li><a href="order.php">Order</a></li>

<li><a href="login.php">Login</a></li>

<li><a href="register.php">Register</a></li>

</ul>

</nav>

<section class="hero">

<div class="left">

<h4>WELCOME TO CAFECORE</h4>

<h1>
Start Your Day With
<span>Perfect Coffee</span>
</h1>

<p>
Enjoy freshly brewed coffee, delicious snacks,
and unforgettable taste in a warm and cozy atmosphere.
</p>

<a href="menu.php" class="btn btn1">
Explore Menu
</a>

<a href="order.php" class="btn btn2">
Order Now
</a>

</div>

<div class="right">

<img src="images/coffee.png" alt="Coffee">

<div class="floating card1">
☕ Fresh Coffee
</div>

<div class="floating card2">
⭐ 4.9 Rating
</div>

</div>

</section>


<section class="category">

<h1 class="heading">
Our Categories
</h1>

<div class="cat-box">

<div class="cat">
<h2>☕</h2>
<h3>Coffee</h3>
<p>Fresh Brewed Coffee</p>
</div>

<div class="cat">
<h2>🍔</h2>
<h3>Snacks</h3>
<p>Hot & Crispy</p>
</div>

<div class="cat">
<h2>🍰</h2>
<h3>Desserts</h3>
<p>Sweet Treats</p>
</div>

<div class="cat">
<h2>🥤</h2>
<h3>Drinks</h3>
<p>Cold Refreshments</p>
</div>

</div>

</section>


<!-- ABOUT -->

<section class="about">

<div>

<img src="images/shop.jpg">

</div>

<div>

<h5>ABOUT US</h5>

<h1>We Serve Happiness In Every Cup</h1>

<p>

At CafeCore we prepare premium coffee,
delicious snacks and desserts using
fresh ingredients and quality products.

</p>

<p>

Our mission is to provide customers with
the best coffee experience in a relaxing
environment.

</p>

<a href="menu.php" class="btn btn1">
View Menu
</a>

</div>

</section>


<!-- COUNTER -->

<section class="counter">

<div>

<h1>1000+</h1>

<p>Orders</p>

</div>

<div>

<h1>500+</h1>

<p>Happy Customers</p>

</div>

<div>

<h1>25+</h1>

<p>Coffee Types</p>

</div>

<div>

<h1>5★</h1>

<p>Customer Rating</p>

</div>

</section>


<section class="best">

<h1 class="heading">
Best Sellers
</h1>

<div class="product-box">

<div class="product">
<img src="images/coffee.jpg">
<h3>Espresso</h3>
<div class="price">₹100</div>
<a href="order.php?product=Espresso"><button>Order Now</button></a>
</div>

<div class="product">
<img src="images/cappuccino.jpg">
<h3>Cappuccino</h3>
<div class="price">₹120</div>
<a href="order.php?product=Cappuccino"><button>Order Now</button></a>
</div>

<div class="product">
<img src="images/burger.jpg">
<h3>Burger</h3>
<div class="price">₹180</div>
<a href="order.php?product=Burger"><button>Order Now</button></a>
</div>

<div class="product">
<img src="images/pizza.jpg">
<h3>Pizza</h3>
<div class="price">₹250</div>
<a href="order.php?product=Pizza"><button>Order Now</button></a>
</div>

</div>

</section>

<!-- GALLERY -->

<section class="gallery">

<h1 class="heading">
Our Gallery
</h1>

<div class="gallery-box">

<img src="images/shop.jpg">
<img src="images/shop2.jpg">
<img src="images/image.jpg">

</div>

</section>

<!-- REVIEWS -->

<section class="review">

<h1 class="heading">
What Our Customers Say
</h1>

<div class="review-box">

<div class="review-card">
⭐⭐⭐⭐⭐
<p>
Best coffee and very friendly staff.
</p>
<h3>Rahul Patel</h3>
</div>

<div class="review-card">
⭐⭐⭐⭐⭐
<p>
Amazing food quality and fast service.
</p>
<h3>Priya Shah</h3>
</div>

<div class="review-card">
⭐⭐⭐⭐⭐
<p>
My favourite cafe for coffee and snacks.
</p>
<h3>Amit Joshi</h3>
</div>

</div>

</section>

<footer>

<div class="footer-grid">

<div>
<h2>CafeCore</h2>
<p>Fresh Coffee, Delicious Food & Great Experience.</p>
</div>

<div>
<h2>Quick Links</h2>
<a href="index.php">Home</a>
<a href="menu.php">Menu</a>
<a href="order.php">Order</a>
<a href="login.php">Login</a>
</div>

<div>
<h2>Contact</h2>
<p>📍 Jamnagar, Gujarat</p>
<p>📞 +91 9876543210</p>
<p>✉ info@cafecore.com</p>
</div>

<div>
<h2>Opening Hours</h2>
<p>Mon - Sun</p>
<p>09:00 AM - 11:00 PM</p>
</div>

</div>

<div class="copy">

© 2026 CafeCore. All Rights Reserved.

</div>

</footer>

</body>
</html>