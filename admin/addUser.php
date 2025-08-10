<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
if (isset($_POST['add'])) {
  try {
    //checking empty fields
    if (empty($_POST['username']) || empty($_POST['password']) || empty($_POST['name'])) {
      $_SESSION['status'] = "All fields are required!";
    } else {
      include('../connect.php');
      //checking login info into database
      $row = 0;
      $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username=? and flag='Y'");
      mysqli_stmt_bind_param($stmt, "s", $_POST['username']);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      $row = mysqli_num_rows($result);
      if ($row == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO users (username, pass, role, name) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $_POST['username'], $_POST['password'], $_POST['role'], $_POST['name']);
        mysqli_stmt_execute($stmt);
        $_SESSION['status'] = $_POST['username'] . " user created sucessfully";
      } else {
        $_SESSION['status'] = "Username already exists";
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
      <p class="h2">ADD USERS</p>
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
      <label for="username">Enter Username:</label>
      <input type="text" class="form-control" id="username" placeholder="username" name="username">
      <small id="usernameHelp" class="form-text text-muted">Choose a unique username</small>
    </div>
    <div class="form-group">
      <label for="password">Enter Password:</label>
      <input type="password" class="form-control" id="password" placeholder="password" name="password">
      <small id="passwordHelp" class="form-text text-muted">Password must be at least 8 characters long</small>
    </div>
    <div class="form-group">
      <label for="role">Select Role:</label>
      <select class="form-control" id="role" name="role">
        <option value="staff">Staff</option>
        <option value="admin">Admin</option>
      </select>
    </div>
    <div class="form-group">
      <label for="name">Enter Name:</label>
      <input type="text" class="form-control" id="name" placeholder="name" name="name">
    </div>
    <div id="button">
    <button type="submit" class="btn btn-primary" name="add">Create User</button>
  </div>
  </form>
  <?php include('../footer.php'); ?>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>