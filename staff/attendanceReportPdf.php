<?php
session_start();
if (empty($_SESSION['uId'])) {
  header("Location:../index.php");
  exit;
}


require('fpdf185/fpdf.php');
include('../connect.php');

$uId = $_SESSION['uId'];

// Get the list of subjects assigned to the current user
$sql = "SELECT s.subId, s.subName
        FROM allocation AS a
        JOIN subjects AS s ON a.subId = s.subId
        WHERE a.uId = $uId";
$result = $conn->query($sql);

function generatePivotQuery($startDate, $endDate,$lectureCount)
{
  $dates = generateDateRange($startDate, $endDate);
  $query = '';
  foreach ($dates as $date) {
    $query .= "GROUP_CONCAT(IF(DATE_FORMAT(a.timestamp, '%d/%m/%y') = '$date', a.status, NULL)) AS '$date',";
  }
  $query .= "SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) AS attendance_count, 
             FORMAT(SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END)/$lectureCount*100, 2) AS attendance_percentage";
  return rtrim($query, ',');
}



function generateDateRange($startDate, $endDate)
{
  $dates = array();
  $currentDate = strtotime($startDate);
  $endDate = strtotime($endDate);
  while ($currentDate <= $endDate) {
    $date = date('d/m/y', $currentDate);
    $dates[] = $date;
    $currentDate = strtotime('+1 day', $currentDate);
  }
  return $dates;
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $subId = $_POST['subject'];

  // Get subject name
  $sql = "SELECT subName FROM subjects WHERE subId=$subId";
  $result = $conn->query($sql);
  $subNm = $result->fetch_assoc()['subName'];

  // Get start and end date from form
  $startDate = $_POST['startDate'];
  $endDate = $_POST['endDate'];
  $type = $_POST['type'];
  $batch = $_POST['batch'];

  $sql_lecture_count = "  SELECT COUNT(DISTINCT timestamp) AS lecture_count 
  FROM attendance 
  WHERE subId = $subId
  AND type = '$type'
  AND DATE(timestamp) BETWEEN '$startDate' AND '$endDate'";
  $lecture_count_result = $conn->query($sql_lecture_count);
  $lectureCount = $lecture_count_result->fetch_assoc()['lecture_count'];
  

    // Query to get attendance records for each student between two dates
  $sql = "SELECT s.enNo, s.sNm,
          " . generatePivotQuery($startDate, $endDate,$lectureCount) . ",
          (SELECT COUNT(DISTINCT DATE(timestamp)) AS lecture_count FROM attendance WHERE subId = $subId AND type='PR' AND enNo IN (SELECT enNo FROM student WHERE batch = $batch)) AS lecture_count
          FROM student AS s
          LEFT JOIN attendance AS a ON s.enNo = a.enNo 
                     AND DATE(a.timestamp) BETWEEN '$startDate' AND '$endDate'
                     AND a.type = '$type'
          WHERE s.sem = (SELECT sem FROM subjects WHERE subId=$subId) AND a.subId=$subId";
  
  if ($batch != 0) {
    $sql .= " AND s.batch = $batch";
  }
  $sql .= " GROUP BY s.enNo, s.sNm";

  // Execute query and get results
  $result = $conn->query($sql);

  // Create new PDF document
  $pdf = new FPDF('L');
  $pdf->AddPage('L');

  // Add title
  $pdf->SetFont('Arial', 'B', 12);
  $pdf->Cell(0, 10, 'Attendance Report', 0, 1, 'C');

  // Add subject name, date range, type, batch, and lecture count
  $pdf->SetFont('Arial', '', 10);
  $pdf->Cell(0, 10, "Subject: $subNm    Date Range: $startDate to $endDate    Type: $type", 0, 1, 'L');
  if ($batch != 0) {
    $pdf->Cell(0, 10, "Batch: $batch    Total lectures conducted: $lectureCount", 0, 1, 'L');
  } else {
    $pdf->Cell(0, 10, "Total lectures conducted: $lectureCount", 0, 1, 'L');
  }


  // Add table headers
  $pdf->SetFont('Arial', 'B', 10);
  $pdf->Cell(22, 10, 'En No.', 1, 0, 'C');
  $pdf->Cell(50, 10, 'Name', 1, 0, 'C');
  foreach (generateDateRange($startDate, $endDate) as $date) {
    $pdf->SetFont('Arial', 'B', 7);
    $pdf->Cell(10, 10, $date, 1, 0, 'C');
  }
  $pdf->SetFont('Arial', 'B', 10);
  $pdf->Cell(10, 10, 'Count', 1, 0, 'C');
  $pdf->Cell(12, 10, 'Per', 1, 1, 'C');

  // Loop through result and add data to table
  $pdf->SetFont('Arial', '', 9);
  while ($row = $result->fetch_assoc()) {
    $pdf->Cell(22, 10, $row['enNo'], 1, 0, 'C');
    $pdf->Cell(50, 10, $row['sNm'], 1, 0, 'L');
    foreach (generateDateRange($startDate, $endDate) as $date) {
      $pdf->Cell(10, 10, $row[$date], 1, 0, 'C');
    }
    $pdf->Cell(10, 10, $row['attendance_count'], 1, 0, 'C');
    $pdf->Cell(12, 10, $row['attendance_percentage'] . '%', 1, 1, 'C');
  }


  // Output PDF
  $pdf->Output();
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
  <?php include('navbarStaff.php'); ?>
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6 offset-md-3">
        <form method="post">
          <div class="form-group">
            <label for="subject">Subject:</label>
            <select class="form-control" id="subject" name="subject">
              <?php while ($row = $result->fetch_assoc()) : ?>
                <option value="<?php echo $row['subId']; ?>"><?php echo $row['subName']; ?></option>
              <?php endwhile; ?>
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
          <div class="form-group">
            <label for="batchSelect">Batch:</label>
            <select class="form-control" id="batchSelect" name="batch">
              <option value="0">ALL</option>
              <option value="1">Batch 1</option>
              <option value="2">Batch 2</option>
              <option value="3">Batch 3</option>
            </select>
          </div>
          <div class="form-group">
            <label for="startDate">Start Date:</label>
            <input type="date" class="form-control" id="startDate" name="startDate" required>
          </div>
          <div class="form-group">
            <label for="endDate">End Date:</label>
            <input type="date" class="form-control" id="endDate" name="endDate" required>
          </div>
          <button type="submit" class="btn btn-primary">Generate Report</button>
        </form>
      </div>
    </div>
  </div>
  <?php include('../footer.php'); ?>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>