<?php

include("connection.php");

/* ADD PRODUCT */
if(isset($_POST['add'])){

$name=$_POST['name'];
$price=$_POST['price'];

$image="";

if(isset($_FILES['image'])){

$image=$_FILES['image']['name'];

move_uploaded_file(
$_FILES['image']['tmp_name'],
"images/".$image
);

}

$sql="INSERT INTO products(name,price,image)
VALUES('$name','$price','$image')";

mysqli_query($conn,$sql);

header("Location:products.php");
exit();

}


/* DELETE PRODUCT */
if(isset($_GET['delete'])){

$id=$_GET['delete'];

mysqli_query($conn,"DELETE FROM products WHERE id=$id");

header("Location:products.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Products</title>

<style>

body{
font-family:Arial;
padding:20px;
background:#f2f2f2;
}

.box{
background:white;
padding:20px;
width:350px;
border-radius:10px;
margin-bottom:30px;
}

input{
width:100%;
padding:10px;
margin:8px 0;
}

button{
width:100%;
padding:10px;
background:brown;
color:white;
border:none;
cursor:pointer;
}

.products{
display:flex;
gap:20px;
flex-wrap:wrap;
}

.card{
background:white;
padding:10px;
width:220px;
border-radius:10px;
box-shadow:0 0 10px #ddd;
text-align:center;
}

.card img{
width:100%;
height:180px;
object-fit:cover;
border-radius:10px;
}

.card h3{
margin:10px 0;
}

.del{
background:red;
color:white;
padding:8px;
border:none;
width:100%;
margin-top:5px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text" name="name" placeholder="Product Name" required>

<input type="number" name="price" placeholder="Price" required>

<input type="file" name="image" required>

<button type="submit" name="add">
Add Product
</button>

</form>

</div>

<div class="products">

<?php

$data=mysqli_query($conn,"SELECT * FROM products");

while($row=mysqli_fetch_assoc($data)){

?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>">

<h3><?php echo $row['name']; ?></h3>

<p>₹<?php echo $row['price']; ?></p>

<!-- DELETE BUTTON -->
<a href="products.php?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure to delete this product?')">

<button class="del">Delete</button>

</a>

</div>

<?php } ?>

</div>

</body>
</html>