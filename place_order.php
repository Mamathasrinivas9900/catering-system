<?php
session_start();
include 'db.php';

$items=implode(",",$_POST['items']);
mysqli_query($conn,"INSERT INTO orders VALUES(NULL,'$_SESSION[email]','$items',NOW(),'Pending')");

header("Location:dashboard.php");
?>