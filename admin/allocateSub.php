<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
}
// Connect to the database using PDO
include('../connect.php');


// Fetching data for dropdown menus
$users_query = "SELECT uid,username,name FROM users WHERE Role = 'staff' and flag='Y'";
$users_result = mysqli_query($conn, $users_query);

$subjects_query = "SELECT subId, subCode, subName FROM subjects WHERE flag = 'Y'";
$subjects_result = mysqli_query($conn, $subjects_query);

// Handling form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_POST['uid'];
    $subid = $_POST['subid'];
    $academic_year = $_POST['academic_year'];
    $allocation_query = "INSERT INTO allocation (uId, subId, acYear) VALUES ('$uid', '$subid', '$academic_year')";
    // Check if subId is already allocated
$check_query = "SELECT * FROM allocation WHERE subId = '$subid'";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    // SubId is already allocated
    $_SESSION['status'] = "This subject has already been allocated!";
} else {
    // SubId is not allocated, proceed with allocation
    $allocation_query = "INSERT INTO allocation (uId, subId, acYear) VALUES ('$uid', '$subid', '$academic_year')";
    
    if (!empty($academic_year) && mysqli_query($conn, $allocation_query)) {
        $_SESSION['status'] =  "Allocation successful!";
    } else {
        $_SESSION['status'] = "All fields are required!";
    }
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
    <div class="container mt-5">
        <form method="post" class="p-5 border rounded">
            <center>
                <h2 class="mb-4">Allocate Subject to Teacher</h2>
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
                <label for="uid">Teacher:</label>
                <select id="uid" name="uid" class="form-control">
                    <?php while ($row = mysqli_fetch_assoc($users_result)) { ?>
                        <option value="<?php echo $row['uid']; ?>"><?php echo $row['username'] . ' - ' . $row['name']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="subid">Subject:</label>
                <select id="subid" name="subid" class="form-control">
                    <?php while ($row = mysqli_fetch_assoc($subjects_result)) { ?>
                        <option value="<?php echo $row['subId']; ?>"><?php echo $row['subCode'] . ' - ' . $row['subName']; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-group">
                <label for="academic_year">Academic Year:</label>
                <input type="text" id="academic_year" name="academic_year" class="form-control" placeholder="eg.2022-23">
            </div>
            <div id="button">
            <button type="submit" class="btn btn-primary" name="allocate">Allocate Subject</button>
                    </div>
        </form>
    </div>
    <?php include('../footer.php');?>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>