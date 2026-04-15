<?php
include 'db.php';
mysqli_query($conn,"UPDATE orders SET status='Confirmed' WHERE id=$_GET[id]");
header("Location:view_orders.php");
?>