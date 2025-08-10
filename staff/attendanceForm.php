<?php
session_start();
if (empty($_SESSION['uId'])) {
  header("Location:../index.php");
  exit;
}
if (isset($_GET['msg'])) {
  if ($_GET['msg'] == 'success')
    $_SESSION['status'] =  "Attendance submitted successfully!";
  elseif ($_GET['msg'] == 'empty')
    $_SESSION['status'] =  "No Student Founded!";
}

$uId = $_SESSION['uId'];

include('../connect.php');
// retrieve allocated subjects for current staff member
$query = "SELECT subjects.subId, subjects.subName FROM subjects
          INNER JOIN allocation ON subjects.subId = allocation.subId
          WHERE allocation.uId = $uId";

$result = mysqli_query($conn, $query);
?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <link rel="stylesheet" href="css\staff.css">

  <title>Attendance</title>
</head>

<body>
<?php include('navbarStaff.php');?>
  <!-- Wrap your HTML code in a container div with the "container" class -->
  <div class="container p-5" id="contain">
    <div>
      <?php
      if (isset($_SESSION['status'])) {
        echo '<div class="alert alert-success" role="alert">';
        echo $_SESSION['status'];

        unset($_SESSION['status']);
      }
      ?>
    </div>
    <form method="post" action="student_list.php">
      <div class="form-group">
        <label for="subjectSelect">Subject:</label>
        <select class="form-control" id="subjectSelect" name="subject">
          <?php
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $row['subId'] . "'>" . $row['subName'] . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="form-group">
        <label for="typeSelect">Type:</label>
        <select class="form-control" id="type" name="type">
          <option value="TH">Theory</option>
          <option value="PR">Practical</option>
          <option value="TUT">Tutorial</option>
        </select>
      </div>
      <div class="form-group" id="batchSelect">
        <label for="batchSelect">Batch:</label>
        <select class="form-control" id="batch" name="batch">
          <option value="0">ALL</option>
          <option value="1">Batch 1</option>
          <option value="2">Batch 2</option>
          <option value="3">Batch 3</option>
        </select>
      </div>
      <div id="button">
      <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
  <?php include('../footer.php');?>

  <script>
  // get references to the type and batch select elements
  var typeSelect = document.getElementById('type');
  var batchSelect = document.getElementById('batchSelect');
  var batch = document.getElementById('batch');

  // hide the batch select initially and set its value to 0
  batchSelect.style.display = 'none';
  batch.value = '0';

  // add an event listener to the type select to show/hide the batch select based on the selected value
  typeSelect.addEventListener('change', function() {
    if (typeSelect.value === 'PR' || typeSelect.value === 'TUT') {
      batchSelect.style.display = 'block';
    } else {
      batchSelect.style.display = 'none';
      batch.value = '0'; // set batchSelect value to 0 when not displayed
    }
  });
</script>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>