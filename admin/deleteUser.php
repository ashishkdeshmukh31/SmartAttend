<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
  if(isset($_GET["uid"])){
    $uid =$_GET["uid"];
    include('../connect.php');
    mysqli_query($conn, "update users set flag='N' where uid='$uid'");
  }
  header("location:../admin/modifyUser.php");
?> 