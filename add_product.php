<?php
include 'db.php';

$name=$_POST['name'];
$price=$_POST['price'];
$desc=$_POST['desc'];
$image=$_POST['image']; // ✅ added

mysqli_query($conn,"INSERT INTO products VALUES(NULL,'$name','$price','$desc','$image')");

header("Location:dashboard.php");
?>