<?php
  session_start(); // start the session
  if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
  }
  if(isset($_GET["subId"])){
    $subId =$_GET["subId"];
    include('../connect.php');
    mysqli_query($conn, "update subjects set flag='N' where subId='$subId'");
  }
  header("location:../admin/modifySub.php");
?> 