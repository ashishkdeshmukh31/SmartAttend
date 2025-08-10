<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
}
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_POST['add'])) {
    try {
        //checking empty fields
        if (empty($_POST['subCode']) || empty($_POST['subName']) || empty($_POST['class']) || empty($_POST['sem'])) {
            $_SESSION['status'] = "All fields are required!";
        } else {
            include('../connect.php');
            //checking subject info into database
            $stmt = mysqli_prepare($conn, "SELECT * FROM subjects WHERE subCode=? and flag='Y'");
            mysqli_stmt_bind_param($stmt, "s", $_POST['subCode']);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = mysqli_num_rows($result);
            if ($row == 0) {
                $stmt = mysqli_prepare($conn, "INSERT INTO subjects (subCode, subName, class, sem) VALUES (?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssss", $_POST['subCode'], $_POST['subName'], $_POST['class'], $_POST['sem']);
                mysqli_stmt_execute($stmt); 
                $_SESSION['status'] = $_POST['subName'] . " subject created successfully";
            } else {
                $_SESSION['status'] = $_POST['subName'] ." with this code ".$_POST['subCode']." already exists";
            }
        }
    } catch (mysqli_sql_exception $e) {
        $error_msg = $e->getMessage();
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/style.css">

    <title>Attendance Admin</title>
</head>

<body>
    <?php include('navbarAdmin.php'); ?>
    <form method="post" class="p-5">
        <center>
            <p class="h2">ADD SUBJECTS</p>
        </center>
        <?php
        if (isset($_SESSION['status'])) {
            echo '<div class="alert alert-success" role="alert">';
            echo $_SESSION['status'];
            echo '</div>';
            unset($_SESSION['status']);
        }
        ?>
        <div class="form-group">
            <label for="subCode">Enter Subject Code:</label>
            <input type="text" class="form-control" id="subCode" placeholder="subject code" name="subCode">
            <small id="subCodeHelp" class="form-text text-muted">Choose a unique subject code</small>
        </div>
        <div class="form-group">
            <label for="subName">Enter Subject Name:</label>
            <input type="text" class="form-control" id="subName" placeholder="subject name" name="subName">
        </div>
        <div class="form-group">
            <label for="class">Select Class:</label>
            <select class="form-control" id="class" name="class">
                <option value="">--Select Class--</option>
                <option value="1">FY</option>
                <option value="2">SY</option>
                <option value="3">TY</option>
            </select>
        </div>
        <div class="form-group">
            <label for="sem">Select Semester:</label>
            <select class="form-control" id="sem" name="sem">
                <option value="">--Select Semester--</option>
                <option value="1">Semester 1</option>
                <option value="2">Semester 2</option>
                <option value="3">Semester 3</option>
                <option value="4">Semester 4</option>
                <option value="5">Semester 5</option>
                <option value="6">Semester 6</option>
            </select>
        </div>
        <div id="button">
        <button type="submit" class="btn btn-primary" name="add">Add Subject</button>
        </div>
    </form>
    <?php include('../footer.php');?>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>