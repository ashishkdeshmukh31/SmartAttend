<?php
session_start();
if (empty($_SESSION['uId'])) {
    header("Location:../index.php");
    exit;
}

//require('fpdf185/fpdf.php');
include('../connect.php');

$uId = $_SESSION['uId'];

// Get the list of subjects assigned to the current user
$sql = "SELECT s.subId, s.subName
        FROM allocation AS a
        JOIN subjects AS s ON a.subId = s.subId
        WHERE a.uId = $uId";
$result = $conn->query($sql);

function generatePivotQuery($startDate, $endDate, $lectureCount)
{
    $dates = generateDateRange($startDate, $endDate);
    $query = '';
    foreach ($dates as $date) {
        $query .= "GROUP_CONCAT(IF(DATE_FORMAT(a.timestamp, '%d/%m/%y') = '$date', a.status, NULL)) AS '$date',";
    }
    $query .= "SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END) AS attendance_count, FORMAT(SUM(CASE WHEN a.status = 'P' THEN 1 ELSE 0 END)/$lectureCount*100, 2) AS attendance_percentage";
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

    $sql_lecture_count = "  SELECT COUNT(DISTINCT timestamp) AS lecture_count FROM attendance WHERE subId = $subId AND type = '$type' AND batch = $batch AND DATE(timestamp) BETWEEN '$startDate' AND '$endDate'";
    $lecture_count_result = $conn->query($sql_lecture_count);
    $lectureCount = $lecture_count_result->fetch_assoc()['lecture_count'];


    // Query to get attendance records for each student between two dates
    $sql = "SELECT s.enNo, s.rollNo, s.sNm,
          " . generatePivotQuery($startDate, $endDate, $lectureCount) . ",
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


    //     $data = '<table border="1px" class="table table-responsive-sm">
    //   <thead>
    //     <tr>
    //       <th>Subject</th>
    //       <th>Date Range</th>
    //       <th>Type</th>
    //       <th>Batch</th>
    //       <th>Lecture Count</th>
    //     </tr>
    //   </thead>
    //   <tbody>
    //     <tr>
    //       <td>' . $subNm . '</td>
    //       <td>' . $startDate . '-' . $endDate . '</td>
    //       <td>' . $type . '</td>
    //       <td>' . $batch . '</td>
    //       <td>' . $lectureCount . '</td>
    //     </tr>
    //   </tbody>
    // </table>';

    //     $data .= '<table border="1px" class="table table-responsive-sm">
    //   <thead>
    //     <tr>
    //       <th>En No</th>
    //       <th>Name</th>';
    //     foreach (generateDateRange($startDate, $endDate) as $date) {
    //         $data .= "<th>" . $date . "</th>";
    //     }
    //     $data .= '<th>Count</th><th>Per</th></tr></thead><tbody>';
    //     while ($row = $result->fetch_assoc()) {
    //         $data .= '<tr><td>' . $row["enNo"] . '</td><td>' . $row["sNm"] . '</td>';
    //         foreach (generateDateRange($startDate, $endDate) as $date) {
    //             $data .= '<td>' . $row[$date] . '</td>';
    //         }
    //         $data .= '<td>' . $row["attendance_count"] . '</td><td>' . $row["attendance_percentage"] . '%</td></tr>';
    //     }
    //     $data .= '</tbody></table>';

    //header("Content-Type: application/vnd.ms-excel");
    //header("Content-Disposition: attachment; filename=".$subNm."-".$type."-".$batch.".xls");
    //echo $data;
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
    <link rel="stylesheet" type="text/css" href="css/staff.css">

    <title>Attendance Admin</title>
</head>

<body>
    <?php include('navbarStaff.php'); ?>

    <table border="1px" class="table table-responsive-sm">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Date Range</th>
                <th>Type</th>
                <th>Batch</th>
                <th>Lecture Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo $subNm; ?></td>
                <td><?php echo $startDate; ?> - <?php echo $endDate; ?></td>
                <td><?php echo $type; ?></td>
                <td><?php echo $batch; ?></td>
                <td><?php echo $lectureCount; ?></td>
            </tr>
        </tbody>
    </table>

    <div class="table-wrapper">
        <table border="1px" class="table table-responsive-sm">
            <thead>
                <tr>
                    <th>En No</th>
                    <th>Roll No</th>
                    <th>Name</th>
                    <?php foreach (generateDateRange($startDate, $endDate) as $date) { ?>
                        <th><?php echo $date; ?></th>
                    <?php } ?>
                    <th>Count</th>
                    <th>Per</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row["enNo"]; ?></td>
                        <td><?php echo $row["rollNo"]; ?></td>
                        <td><?php echo $row["sNm"]; ?></td>
                        <?php foreach (generateDateRange($startDate, $endDate) as $date) { ?>
                            <td><?php echo $row[$date]; ?></td>
                        <?php } ?>
                        <td><?php echo $row["attendance_count"]; ?></td>
                        <td><?php echo $row["attendance_percentage"]; ?>%</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <style>
        .table-wrapper {
            height: 100%;
            /* set a fixed height for the wrapper */
            overflow: auto;
            /* enable vertical scrolling */
        }
    </style>

    <br>
    <a class="btn btn-primary btn-sm" href="../staff/downloadExcel.php?subject=<?php echo $subId ?>&startDate=<?php echo $startDate ?>&endDate=<?php echo $endDate ?>&type=<?php echo $type ?>&batch=<?php echo $batch ?>">Download Excel</a>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>