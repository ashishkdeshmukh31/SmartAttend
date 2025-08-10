<?php
////Roll no logic is not added
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Writer\Common\Creator\WriterFactory;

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

    $sql_lecture_count = "SELECT COUNT(DISTINCT timestamp) AS lecture_count FROM attendance WHERE subId = $subId AND type='$type'";
    $lecture_count_result = $conn->query($sql_lecture_count);
    $lectureCount = $lecture_count_result->fetch_assoc()['lecture_count'];


    // Query to get attendance records for each student between two dates
    $sql = "SELECT s.enNo, s.sNm,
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


    $data = '<table border="1px">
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
      <td>' . $subNm . '</td>
      <td>' . $startDate . '-' . $endDate . '</td>
      <td>' . $type . '</td>
      <td>' . $batch . '</td>
      <td>' . $lectureCount . '</td>
    </tr>
  </tbody>
</table>';

    $data .= '<table border="1px">
  <thead>
    <tr>
      <th>En No</th>
      <th>Name</th>';
    foreach (generateDateRange($startDate, $endDate) as $date) {
        $data .= "<th>" . $date . "</th>";
    }
    $data .= '<th>Count</th><th>Per</th></tr></thead><tbody>';
    while ($row = $result->fetch_assoc()) {
        $data .= '<tr><td>' . $row["enNo"] . '</td><td>' . $row["sNm"] . '</td>';
        foreach (generateDateRange($startDate, $endDate) as $date) {
            $data .= '<td>' . $row[$date] . '</td>';
        }
        $data .= '<td>' . $row["attendance_count"] . '</td><td>' . $row["attendance_percentage"] . '%</td></tr>';
    }
    $data .= '</tbody></table>';

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=".$subNm."-".$type."-".$batch.".xls");
    echo $data;

// require_once 'Spout/Autoloader/autoload.php';
// include('Spout/Writer/Common/Creator/WriterEntityFactory.php');
// include('Spout/Common/Entity/Row.php');
// include('Spout/Common/Entity/Cell.php');

// // Create a new writer instance
// $writer = WriterEntityFactory::createXLSXWriter();

// // Open the file stream
// $writer->openToBrowser('attendance.xlsx');

// // Write the table headers
// $headerRow = WriterEntityFactory::createRowFromArray(array('Subject', 'Date Range', 'Type', 'Batch', 'Lecture Count'));
// $writer->addRow($headerRow);

// // Write the table data
// $dataRow = WriterEntityFactory::createRowFromArray(array($subNm, $startDate . '-' . $endDate, $type, $batch, $lectureCount));
// $writer->addRow($dataRow);

// // Write the attendance data
// $headerRow = WriterEntityFactory::createRowFromArray(array('En No', 'Name'));
// $writer->addRow($headerRow);
// foreach (generateDateRange($startDate, $endDate) as $date) {
//     $headerRow = WriterEntityFactory::createCell($date);
//     $writer->addCell($headerRow);
// }
// $headerRow = WriterEntityFactory::createRowFromArray(array('Count', 'Per'));
// $writer->addRow($headerRow);

// while ($row = $result->fetch_assoc()) {
//     $dataRow = WriterEntityFactory::createRowFromArray(array($row["enNo"], $row["sNm"]));
//     foreach (generateDateRange($startDate, $endDate) as $date) {
//         $dataRow->addCell(WriterEntityFactory::createCell($row[$date]));
//     }
//     $dataRow->addCell(WriterEntityFactory::createCell($row["attendance_count"]));
//     $dataRow->addCell(WriterEntityFactory::createCell($row["attendance_percentage"] . '%'));
//     $writer->addRow($dataRow);
// }


// // Close the writer and file stream
// $writer->close();


}
