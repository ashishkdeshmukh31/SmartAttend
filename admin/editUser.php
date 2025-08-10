<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
$uid = "";
$username = "";
$pass = "";
$role = "";
$name = "";
include('../connect.php');
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
  if (!isset($_GET["uid"])) {
    header("location: modifyUser.php");
    exit;
  }
  $uid = $_GET["uid"];
  $result = mysqli_query($conn, "select * from users where uid='$uid'");
  $row = mysqli_fetch_assoc($result);
  if ($row == 0) {
    header("location: modifyUser.php");
    exit;
  }
  $username = $row['username'];
  $pass = $row['pass'];
  $role = $row['role'];
  $name = $row['name'];
} else {
  $uid = $_POST["uid"];
  $username = $_POST['username'];
  $pass = $_POST['password'];
  $role = $_POST['role'];
  $name = $_POST['name'];
  $usernameTaken = false; // Flag to indicate if the new username is already taken
  do {
    // Check if all fields are filled in
    if (empty($username) || empty($pass) || empty($role) || empty($name)) {
      $_SESSION['status'] = "All Fields are required!";
      break;
    }
    // Check if the new username already exists in the database
    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($result) > 0) {
      $usernameTaken = true;
      break;
    }
    mysqli_query($conn, "update users set username='$username',pass='$pass',role='$role',name='$name' where uid='$uid'");
    $_SESSION['status'] = "User Updated!";
    header("location:modifyUser.php");
  } while (false);
  // Display an alert message if the new username is already taken
  if ($usernameTaken) {
    $_SESSION['status'] = "Username is already taken!";
    //header("location:modifyUser.php");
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
      <p class="h2">EDIT USER</p>
    </center>
    <input type="hidden" value="<?php echo $uid; ?>">
    </div>
    <?php
    if (isset($_SESSION['status'])) {
      echo '<div class="alert alert-success" role="alert">';
      echo $_SESSION['status'];

      unset($_SESSION['status']);
    }
    ?>
    </div>
    <div class="form-group">
      <label for="uid">Enter UserID:</label>
      <input type="text" class="form-control" id="uid" placeholder="UID" name="uid" value="<?php echo $uid ?>" readonly>
    </div>
    <div class="form-group">
      <label for="username">Enter Username:</label>
      <input type="text" class="form-control" id="username" placeholder="Username" name="username" value="<?php echo $username ?>">
      <small id="emailHelp" class="form-text text-muted">We'll never share your username with anyone else.</small>
    </div>
    <div class="form-group">
      <label for="password">Enter Password:</label>
      <input type="text" class="form-control" id="password" placeholder="Password" name="password" value="<?php echo $pass ?>">
    </div>
    <div class="form-group">
      <label for="role">Role:</label>
      <select id="role" name="role" class="form-control">
        <option value="admin" <?php if ($role == 'admin') echo 'selected'; ?>>Admin</option>
        <option value="staff" <?php if ($role == 'staff') echo 'selected'; ?>>Staff</option>
      </select>
    </div>
    <div class="form-group">
      <label for="username">Name:</label>
      <input type="text" class="form-control" id="name" placeholder="Name" name="name" value="<?php echo $name ?>">
    </div>
    <div class="text-center">
    <div id="button">
      <button type="submit" class="btn btn-primary">MODIFY</button>
    </div>
    </div>
  </form>
  <?php include('../footer.php');?>
  <!-- Optional JavaScript -->
  
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>