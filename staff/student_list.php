<?php
session_start();
if (empty($_SESSION['uId'])) {
    header("Location: attendanceForm.php");
    exit;
}

$uId = $_SESSION['uId'];

include('../connect.php');

// Get the form data
$subject = $_POST['subject'];
$type = $_POST['type'];
$batch = $_POST['batch'];

// Get the academic year from the allocation table
$query_academic_year = "SELECT acYear FROM allocation WHERE subId = $subject AND uId = $uId";
$result_academic_year = mysqli_query($conn, $query_academic_year);
$row_academic_year = mysqli_fetch_assoc($result_academic_year);
$acYear = $row_academic_year['acYear'];

// Build the query to retrieve the student data

$query = "SELECT s.* FROM student s
          JOIN subjects sub ON s.sem = sub.sem
          JOIN allocation a ON sub.subId = a.subId
          WHERE sub.subId = $subject AND s.flag = 'Y' AND s.acYear = '$acYear'";
if ($batch != 0) {
    $query .= " AND (s.batch = $batch OR s.batch = 0)";
} else {
    $query .= " AND s.batch != 0";
}

$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header("Location: attendanceForm.php?msg=empty");
    exit();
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/staff.css">

    <title>Attendance Admin</title>
</head>

<body>
<?php include('navbarStaff.php');?>
    <!-- Wrap your HTML code in a container div with the "container" class -->
    <div class="container">
        <div class="header">
        <h1>Student List</h1>
        </div>
        
        <form method="post" action="submit_attendance.php">
        <label>* just click the absent students</label>
            <input type="hidden" name="subject" value="<?php echo $subject; ?>">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
            <input type="hidden" name="batch" value="<?php echo $batch; ?>">
            <table class="table table-responsive-sm">
                <thead>
                    <tr>
                        <th>EnrollNo</th>
                        <th>RollNo</th>
                        <th>StudentName</th>
                        <th>SEM</th>
                        <th>Batch</th>
                    </tr>
                </thead>
                <tbody>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr class="attendance-row table-success">
        <td><?php echo $row['enNo']; ?></td>
        <td><?php echo $row['rollNo']; ?></td>
        <td><?php echo $row['sNm']; ?></td>
        <td><?php echo $row['sem']; ?></td>
        <td><?php echo $row['batch']; ?></td>
        <td id="radio">
            <input type="radio" name="attendance[<?php echo $row['enNo']; ?>]" value="P" checked>
        </td>
    </tr>
<?php } ?>
</tbody>
            </table>
            <div id="button">
            <button type="submit" class="btn btn-primary">Submit Attendance</button>
  </div>
        </form>
    </div>
    <?php include('../footer.php');?>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- Add this before the closing </body> tag -->

    <script>
$(document).ready(function() {
  // Hide the radio buttons
   $('input[type="radio"]').hide();
  // Add click event listener to table rows
  $('tbody tr').click(function() {
    // Toggle the radio button selection between 'P' and 'A'
    if ($(this).find('input[type="radio"]').val() == 'P') {
      $(this).find('input[type="radio"]').val('A').prop('checked', true);
    } else {
      $(this).find('input[type="radio"]').val('P').prop('checked', true);
    }
    
    // Change the color of the row
    if ($(this).find('input[type="radio"]:checked').val() == 'P') {
      $(this).addClass('table-success');
      $(this).removeClass('table-danger');
    } else {
      $(this).addClass('table-danger');
      $(this).removeClass('table-success');
    }
  });
});
</script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>