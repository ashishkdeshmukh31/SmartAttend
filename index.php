<?php
if (isset($_POST['login'])) {

  try {
    //checking empty fields
    if (empty($_POST['username'])) {
      $_SESSION['status'] = "Username is required!";
    }
    if (empty($_POST['password'])) {
      $_SESSION['status'] = "Password is required!";
    }

    include('connect.php');
    //checking login info into database
    $row = 0;
    $result = mysqli_query($conn, "select * from users where username='$_POST[username]' and pass='$_POST[password]' and role='$_POST[role]' and flag='Y'");
    $row = mysqli_num_rows($result);
    $user = mysqli_fetch_assoc($result);

    if ($row > 0 && $_POST["role"] == 'staff') {
      session_start();
      $_SESSION['uId'] = $user['uid'];
      $_SESSION['name'] = $user['name'];
      header('location: staff/attendanceForm.php');
    } else if ($row > 0 && $_POST["role"] == 'admin') {
      session_start();
      $_SESSION['uId'] = $user['uid'];
      $_SESSION['name'] = $user['name'];
      header('location: admin/index.php');
    } else {
      $_SESSION['status'] = "Password or Username is Wrong!";
    }
  }
  //end of try block
  catch (Exception $e) {
    $error_msg = $e->getMessage();
  }
  //end of try-catch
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

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js" integrity="sha512-Eak/29OTpb36LLo2r47IpVzPBLXnAMPAVypbSZiZ4Qkf8p/7S/XRG5xp7OKWPPYfJT6metI+IORkR5G8F900+g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.js" integrity="sha512-Rd5Gf5A6chsunOJte+gKWyECMqkG8MgBYD1u80LOOJBfl6ka9CtatRrD4P0P5Q5V/z/ecvOCSYC8tLoWNrCpPg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script>
    new WOW().init();
  </script>

  <link rel="stylesheet" type="text/css" href="css/style.css">

  <style>
    body {
      background-image: url("images/bg.jpg");
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center center;
      padding-bottom: 10%;
    }

    @media screen and (max-width: 600px) {
      body {
        padding-bottom: 50%;
      }
    }
  </style>

  <title>Attendance Login</title>
</head>

<body>
  <div class="container mx-auto wow animate__animated animate__fadeInUp">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card">
          <div class="card-title text-center animate__animated animate__zoomIn">
            Login
          </div>
          <div class="card-body animate__animated animate__fadeIn">
            <?php if (isset($_SESSION['status'])) : ?>
              <div class="alert alert-success" role="alert">
                <?php echo $_SESSION['status']; ?>
              </div>
            <?php unset($_SESSION['status']);
            endif; ?>
            <form method="post">
              <div class="form-group">
                <input type="text" class="form-control animate__animated animate__fadeInDown" id="username" placeholder="Enter Username" name="username">
              </div>
              <div class="form-group">
                <input type="password" class="form-control animate__animated animate__fadeInDown" id="password" placeholder="Enter Password" name="password">
              </div>
              <div class="form-group animate__animated animate__fadeIn">
                <div class="form-check ">
                  <label for="role" id="role">SELECT ROLE:</label>
                  <input class="form-check-input animate__animated animate__fadeInLeft" type="radio" name="role" id="admin" value="admin" checked>
                  <label class="form-check-label animate__animated animate__fadeInLeft" for="admin">Admin</label>

                  <input class="form-check-input animate__animated animate__fadeInRight" type="radio" name="role" id="staff" value="staff">
                  <label class="form-check-label animate__animated animate__fadeInRight" for="staff">Staff</label>
                </div>
              </div>
              <div class="text-center animate__animated animate__fadeInUp">
                <button type="submit" class="btn btn-primary" name="login">Login</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer class="page-footer font-small bg-dark text-white fixed-bottom mt-3">
    <div class="footer-year text-center py-3">
      &copy; <?php echo date("Y "); ?><a href="team.php" style="color: Yellow; text-decoration: underline;">FutureTechies Team</a>
    </div>
  </footer>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>