<?php
  session_start(); // start the session
  if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
  }
  if(isset($_GET["enNo"])){
    $enNo =$_GET["enNo"];
    include('../connect.php');
    mysqli_query($conn, "update student set flag='N' where enNo='$enNo'");
  }
  header("location:../admin/modifyStudent.php");
?> 