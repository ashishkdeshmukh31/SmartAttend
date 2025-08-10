<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
$aId = "";
$uId = "";
$subId = "";
$acYear = "";

// include the database connection file
include('../connect.php');

// Fetching data for dropdown menus
$users_query = "SELECT uid,username,name FROM users WHERE Role = 'staff' and flag='Y'";
$users_result = mysqli_query($conn, $users_query);

$subjects_query = "SELECT subId, subCode, subName FROM subjects WHERE flag = 'Y'";
$subjects_result = mysqli_query($conn, $subjects_query);

// if the request method is GET, retrieve the student record to be modified
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  if (!isset($_GET["aId"])) {
    header("location: modifyAllocation.php");
    exit;
  }
  $aId = $_GET["aId"];
  $result = mysqli_query($conn, "select * from allocation where aId='$aId'");
  $row = mysqli_fetch_assoc($result);
  if ($row == 0) {
    header("location: modifyAllocation.php");
    exit;
  }
  $subId = $row['subId'];
  $uId = $row['uId'];
  $acYear = $row['acYear'];
} else if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $aId = $_POST['aId'];
  $uId = $_POST['uid'];
  $subId = $_POST['subid'];
  $acYear = $_POST['academic_year'];
  $allocation_query = "update allocation set uId='$uId', subId='$subId', acYear='$acYear' where aId='$aId'";
  // Check if subId is already allocated
  $check_query = "SELECT * FROM allocation WHERE subId = '$subId' and uId != '$uId' ";
  $check_result = mysqli_query($conn, $check_query);

  if (mysqli_num_rows($check_result) > 0) {
    // SubId is already allocated
    $_SESSION['status'] = "This subject has already been allocated!";
  } else {
    // SubId is not allocated, proceed with allocation
    if (!empty($acYear) && mysqli_query($conn, $allocation_query)) {
      $_SESSION['status'] = "Allocation successful!";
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

  <form method="post" class="p-5 border rounded">
    <center>
      <h2 class="mb-4">Edit Subject allocated to Teacher</h2>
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
      <label for="aId">Allocation ID:</label>
      <input type="text" class="form-control" id="aId" placeholder="aID" name="aId" value="<?php echo $aId ?>" readonly>
    </div>
    <div class="form-group">
      <label for="uid">Teacher:</label>
      <select id="uid" name="uid" class="form-control">
        <?php while ($row = mysqli_fetch_assoc($users_result)) { ?>
          <option value="<?php echo $row['uid']; ?>" <?php if ($row['uid'] == $uId) {
                                                        echo 'selected';
                                                      } ?>><?php echo $row['username'] . ' - ' . $row['name']; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label for="subid">Subject:</label>
      <select id="subid" name="subid" class="form-control">
        <?php while ($row = mysqli_fetch_assoc($subjects_result)) { ?>
          <option value="<?php echo $row['subId']; ?>" <?php if ($row['subId'] == $subId) {
                                                          echo 'selected';
                                                        } ?>><?php echo $row['subCode'] . ' - ' . $row['subName']; ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="form-group">
      <label for="academic_year">Academic Year:</label>
      <input type="text" id="academic_year" name="academic_year" class="form-control" placeholder="eg.2022-23" value="<?php echo $acYear; ?>">
    </div>
    <div id="button">
    <button type="submit" class="btn btn-primary" name="allocate">Modify</button>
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