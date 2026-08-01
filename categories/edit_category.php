<?php

include("../database/db.php");

$id=$_GET['id'];

if(isset($_POST['update'])){

$name=$_POST['category'];

$sql="UPDATE category

SET category_name='$name'

WHERE id='$id'";

mysqli_query($conn,$sql);

echo "Updated";

}

?>

<form method="POST">

<input
name="category">

<button
name="update">

Update

</button>

</form>
