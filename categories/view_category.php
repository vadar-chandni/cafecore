<?php

include("../database/db.php");

$sql="SELECT * FROM category";

$result=mysqli_query($conn,$sql);

echo "<h2>Category List</h2>";

if(mysqli_num_rows($result)>0){

while(
$row=mysqli_fetch_assoc($result)
){

echo $row["id"];

echo " - ";

echo $row["category_name"];

echo "<br>";

}

}

else{

echo "No Data Found";

}

?>
