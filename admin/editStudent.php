<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
$enNo = "";
$sNm = "";
$sem = "";
$acYear = "";
$batch = "";

// include the database connection file
include('../connect.php');

// if the request method is GET, retrieve the student record to be modified
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  if (!isset($_GET["enNo"])) {
    header("location: modifyStudent.php");
    exit;
  }
  $enNo = $_GET["enNo"];  
  $result = mysqli_query($conn, "select * from student where enNo='$enNo'");
  $row = mysqli_fetch_assoc($result);
  if ($row == 0) {
    header("location: modifyStudent.php");
    exit;
  }
  $sNm = $row['sNm'];
  $sem = $row['sem'];
  $acYear = $row['acYear'];
  $batch = $row['batch'];
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // if the request method is POST, update the student record
  $enNo = $_POST["enNo"];
  $sNm = $_POST['sNm'];
  $sem = $_POST['sem'];
  $acYear = $_POST['acYear'];
  $batch = $_POST['batch'];

  do {
    if (empty($enNo) || empty($sNm) || empty($sem) || empty($acYear) || empty($batch)) {
      $_SESSION['status'] = "All Fields are required!";
      break;
    }

    mysqli_query($conn, "update student set sNm='$sNm', sem='$sem', acYear='$acYear', batch='$batch' where enNo='$enNo'");
    $_SESSION['status'] = "Student Updated!";
    header("location: modifyStudent.php");
    exit;
  } while (false);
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
      <p class="h2">EDIT STUDENT</p>
    </center>
    <div class="form-group">
      <label for="enNo">Enter Enrollment No:</label>
      <input type="text" class="form-control" id="enNo" placeholder="enNo" name="enNo" value="<?php echo $enNo ?>" readonly>
    </div>
    <div class="form-group">
      <label for="sNm">Enter student Name:</label>
      <input type="text" class="form-control" id="sNm" placeholder="sNm" name="sNm" value="<?php echo $sNm ?>">
      <small id="emailHelp" class="form-text text-muted">We'll never share your username with anyone else.</small>
    </div>
    <div class="form-group">
      <label for="sem">Enter student Semester:</label>
      <select id="sem" name="sem" class="form-control">
        <option value="1" <?php if ($sem == 1) echo 'selected'; ?>>1</option>
        <option value="2" <?php if ($sem == 2) echo 'selected'; ?>>2</option>
        <option value="3" <?php if ($sem == 3) echo 'selected'; ?>>3</option>
        <option value="4" <?php if ($sem == 4) echo 'selected'; ?>>4</option>
        <option value="5" <?php if ($sem == 5) echo 'selected'; ?>>5</option>
        <option value="6" <?php if ($sem == 6) echo 'selected'; ?>>6</option>
      </select>
    </div>
    <div class="form-group">
      <label for="acYear">Enter Academic Year:</label>
      <input type="text" class="form-control" id="acYear" placeholder="ex.2022-23" name="acYear" value="<?php echo $acYear ?>">
    </div>
    <div class="form-group">
      <label for="batch">Select student batch:</label>
      <select id="batch" name="batch" class="form-control">
        <option value="1" <?php if ($batch == 1) echo 'selected'; ?>>1</option>
        <option value="2" <?php if ($batch == 2) echo 'selected'; ?>>2</option>
        <option value="3" <?php if ($batch == 3) echo 'selected'; ?>>3</option>
        <option value="4" <?php if ($batch == 4) echo 'selected'; ?>>4</option>
      </select>
    </div>
    <?php if (isset($_SESSION['status'])) { ?>
      <div class="alert alert-danger" role="alert">
        <?php echo $_SESSION['status']; ?>
      </div>
    <?php unset($_SESSION['status']);
    } ?>
    <div class="text-center">
      <button type="submit" class="btn btn-primary">Update</button>
    </div>
  </form>
  <?php include('../footer.php');?>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/XD1i4j2Q6sXrvX" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>