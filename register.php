<?php
include 'db.php';

mysqli_query($conn,"INSERT INTO users VALUES(NULL,'$_POST[name]','$_POST[email]','$_POST[password]','$_POST[role]')");
header("Location:index.php");
?>