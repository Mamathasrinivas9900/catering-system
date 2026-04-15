<?php
session_start();
include 'db.php';

$email=$_POST['email'];
$password=$_POST['password'];
$role=$_POST['role'];

$res=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$password' AND role='$role'");

if(mysqli_num_rows($res)>0){
    $_SESSION['email']=$email;
    $_SESSION['role']=$role;
    header("Location:dashboard.php");
}else{
    echo "Invalid Login";
}
?>