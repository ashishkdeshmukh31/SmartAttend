<?php
// Start the session
session_start();

// Include the database connection file
include_once("../connect.php");

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!isset($_GET['subId'])) {
        header("location: modifySub.php");
        exit;
    }
    $subCode = "";
    $subName = "";
    $class = "";
    $sem = "";

    $subId = $_GET["subId"];
    $result = mysqli_query($conn, "SELECT * FROM subjects WHERE subId=$subId");
    $row = mysqli_fetch_array($result);
    if ($row == 0) {
        header("location: modifySub.php");
        exit;
    }
    $subCode = $row['subCode'];
    $subName = $row['subName'];
    $class = $row['class'];
    $sem = $row['sem'];
} else {
    $subId = $_POST['subId'];
    $subCode = $_POST['subCode'];
    $subName = $_POST['subName'];
    $class = $_POST['class'];
    $sem = $_POST['sem'];
    $subCodeTaken = false; // Flag to indicate if the new subject code is already taken
    do {
        // Check if all fields are filled in
        if (empty($subId) || empty($subCode) || empty($subName) || empty($class) || empty($sem)) {
            $_SESSION['status'] = "All Fields are required!";
            break;
        }
        // Check if the new subject code already exists in the database
        $result = mysqli_query($conn, "SELECT * FROM subjects WHERE subCode='$subCode' and subId != $subId");
        if (mysqli_num_rows($result) > 0) {
            $subCodeTaken = true;
            $_SESSION['status'] = "This Subject Code already exists!";
            break;
        }
        mysqli_query($conn, "UPDATE subjects SET subCode='$subCode', subName='$subName', class='$class', sem='$sem' WHERE subId='$subId'");
        $_SESSION['status'] = "Subject Updated!";
        break;
    } while (false);
    // Display an alert message if the new subject code is already taken
    if ($subCodeTaken) {
        $_SESSION['status'] = "Subject Code is already taken!";
    }
    if (isset($_SESSION['status'])) {
        echo '<meta http-equiv="refresh" content="1;url=modifySub.php">';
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
    <title>Subject Data</title>
</head>

<body>
    <?php include('navbarAdmin.php'); ?>

    <!-- Display the subject details in the form using Bootstrap 4 -->
    <div class="container">
        <form method="post" class="p-5">
            <div class="form-group">
                <label for="subId">Subject ID:</label>
                <input type="text" class="form-control" name="subId" value="<?php echo $subId ?>" readonly>
            </div>
            <div class="form-group">
                <label for="subCode">Subject Code:</label>
                <input type="text" class="form-control" name="subCode" value="<?php echo $subCode ?>" required>
            </div>
            <div class="form-group">
                <label for="subName">Subject Name:</label>
                <input type="text" class="form-control" name="subName" value="<?php echo $subName ?>" required>
            </div>
            <div class="form-group">
                <label for="class">Class:</label>
                <select class="form-control" name="class" required>
                    <option value="">Select Class</option>
                    <option value="1" <?php if ($class == 1) echo 'selected'; ?>>FY</option>
                    <option value="2" <?php if ($class == 2) echo 'selected'; ?>>SY</option>
                    <option value="3" <?php if ($class == 3) echo 'selected'; ?>>TY</option>
                </select>
            </div>
            <div class="form-group">
                <label for="sem">Semester:</label>
                <select class="form-control" name="sem" required>
                    <option value="">Select Semester</option>
                    <option value="1" <?php if ($sem == 1) echo 'selected'; ?>>1</option>
                    <option value="2" <?php if ($sem == 2) echo 'selected'; ?>>2</option>
                    <option value="3" <?php if ($sem == 3) echo 'selected'; ?>>3</option>
                    <option value="4" <?php if ($sem == 4) echo 'selected'; ?>>4</option>
                    <option value="5" <?php if ($sem == 5) echo 'selected'; ?>>5</option>
                    <option value="6" <?php if ($sem == 6) echo 'selected'; ?>>6</option>
                </select>
            </div>
            <?php if (isset($_SESSION['status'])) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $_SESSION['status']; ?>
                </div>
            <?php unset($_SESSION['status']);
            } ?>
            <div id="button">
            <button type="submit" class="btn btn-primary">MODIFY</button>
            </div>
        </form>
    </div>
    <?php include('../footer.php'); ?>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>