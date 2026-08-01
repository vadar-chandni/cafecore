<?php

session_start();

include("connection.php");

if(!isset($_SESSION['admin'])){
header("Location:admin.php");
exit();
}

/* DELETE */

if(isset($_GET['delete'])){

$email=$_GET['delete'];

mysqli_query(
$conn,
"DELETE FROM register_user WHERE email='$email'"
);

header("Location:users.php");
exit();

}

$data=mysqli_query(
$conn,
"SELECT * FROM register_user"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>Users</title>

<style>

body{
font-family:Arial;
padding:30px;
background:#f5f5f5;
}

table{
width:100%;
background:white;
border-collapse:collapse;
}

th,td{
padding:15px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#3b2417;
color:white;
}

.delete{
background:red;
color:white;
padding:8px 12px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<h1>Users</h1>

<table>

<tr>

<th>Name</th>
<th>Email</th>
<th>Delete</th>

</tr>

<?php
while($row=mysqli_fetch_assoc($data)){
?>

<tr>

<td>
<?= $row['fullname'] ?>
</td>

<td>
<?= $row['email'] ?>
</td>

<td>

<a class="delete"
href="?delete=<?= $row['email'] ?>">

Delete

</a>

</td>

</tr>

<?php } ?>

</table>

</body>

</html>