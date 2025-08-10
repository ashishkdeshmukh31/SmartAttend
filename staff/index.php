<?php
session_start();

if (!isset($_SESSION['uId'])) { // Check if user is not logged in
  header("Location:../index.php"); // Redirect to index page
  exit();
}
include('../connect.php');

// Get the uId of the logged-in staff member
$uId = $_SESSION['uId'];

// Query to get the total number of lectures conducted by the staff member for the latest 5 dates
$sql = "SELECT DATE_FORMAT(a.timestamp, '%Y-%m-%d') as date, al.subId, s.subName, COUNT(DISTINCT a.timestamp) AS lecture_count
        FROM attendance a
        INNER JOIN allocation al ON a.subId = al.subId
        INNER JOIN subjects s ON al.subId = s.subId
        WHERE al.uId = $uId
        GROUP BY al.uId, date, al.subId
        ORDER BY date DESC, al.subId ASC
        LIMIT 5";

$result = $conn->query($sql);

$data = array(['Date']);
$subIds = []; // Keep track of all subIds
while ($row = $result->fetch_assoc()) {
  $date = $row['date'];
  $subId = $row['subId'];
  $subName = $row['subName'];
  $lecture_count = intval($row['lecture_count']);

  // Add the date to the data array if it doesn't exist
  if (!in_array($date, $data[0])) {
    $data[0][] = $date;
  }

  // Add the subId to the data array if it doesn't exist
  if (!isset($subIds[$subId])) {
    $subIds[$subId] = count($data);
    $data[] = [$subName];
  }

  // Add the lecture count to the data array for the corresponding date and subId
  $data[$subIds[$subId]][] = $lecture_count;
}


// Convert the data array to a JSON string to be used by the Google chart
$json_data = json_encode($data);
?>

<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
  <link rel="stylesheet" type="text/css" href="css/style.css">
  <title>Attendance Admin</title>

</head>

<body>
  <?php include('navbarStaff.php'); ?>

  <script type="text/javascript">
  // Load the Google Charts API and call the drawChart function when done
  google.charts.load('current', {
    'packages': ['corechart']
  });
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {
    var data = google.visualization.arrayToDataTable(<?php echo $json_data; ?>);

    var options = {
      title: 'Latest Lecture Count by Subject',
      curveType: 'function',
      legend: {
        position: 'bottom'
      },
      vAxis: {
        title: 'Lecture Count'
      }
    };

    var chart = new google.visualization.LineChart(document.getElementById('chart_div'));

    chart.draw(data, options);
  }
  </script>

  <div id=chart_div></div>

  <?php include('../footer.php'); ?>
  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>