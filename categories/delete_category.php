<?php

include("../database/db.php");

$id=$_GET['id'];

$sql="DELETE FROM category
WHERE id='$id'";

mysqli_query($conn,$sql);

echo "Deleted";

?>
