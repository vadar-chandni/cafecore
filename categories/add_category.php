<?php

include("../database/db.php");

if(isset($_POST['save'])){

$category=$_POST['category'];

$sql=" INSERT INTO category(category_name)

VALUES('$category')";

mysqli_query($conn,$sql);

echo "Category Added";

}

?>

<!DOCTYPE html>

<html>

<body>

<form method="POST">

<input
type="text"
name="category"
placeholder="Enter Category">

<br><br>

<button
name="save">

Add Category

</button>

</form>

</body>

</html>
