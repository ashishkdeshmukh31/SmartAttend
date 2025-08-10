<?php
  session_start(); // start the session
  if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
  }
    include('connect.php');
    $sem = mysqli_query($conn, "select sem from student LIMIT 1");
    //mysqli_query($conn, "update student set flag='N' where enNo='$enNo'");
    
    
    echo $sem;
    //header("location:../admin/modifyStudent.php");
?> 