<?php
session_start();

$email=$_POST['email'] ?? ' ';
$password=$_POST['password'] ?? ' ';

if($email==="admin@gmail.com" && $password==="admin123"){
  $_SESSION['admin']=true;
  header("Location:admin_dashboard.php");
  exit();
}
else{
  echo"<p style='color:red;'>Invalid Admin Credentials</p>";
}