<?php 
// Roll No logic added
// Load PhpSpreadsheet classes
require '..\vendor\autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
// Code to generate the data for the spreadsheet goes here
session_start();
if (empty($_SESSION['uId'])) {
    header("Location:../index.php");
    exit;
}
include('../connect.php');
$uId = $_SESSION['uId'];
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
    $sql = "SELECT s.enNo, s.rollNo, s.sNm, " . generatePivotQuery($startDate, $endDate, $lectureCount) . ", (SELECT COUNT(DISTINCT DATE(timestamp)) AS lecture_count FROM attendance WHERE subId = $subId AND type='PR' AND enNo IN (SELECT enNo FROM student WHERE batch = $batch)) AS lecture_count FROM student AS s LEFT JOIN attendance AS a ON s.enNo = a.enNo  AND DATE(a.timestamp) BETWEEN '$startDate' AND '$endDate' AND a.type = '$type' WHERE s.sem = (SELECT sem FROM subjects WHERE subId=$subId) AND a.subId=$subId";
    if ($batch != 0) {
        $sql .= " AND s.batch = $batch";
    }
    $sql .= " GROUP BY s.enNo, s.sNm";
    // Execute query and get results
    $result = $conn->query($sql);
}

// Create new spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Create new spreadsheet object
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set subject name, type, and total lecture count
$sheet->mergeCells('A1:F1');
$sheet->setCellValue('A1', $subNm . ' - ' . $type . ' - Total Lectures: ' . $lectureCount);

// Set headers for the spreadsheet
$sheet->setCellValue('A2', 'Enrollment Number');
$sheet->setCellValue('B2', 'Roll No');
$sheet->setCellValue('C2', 'Name');

// Set headers for each date in the date range
$column = 'D';
foreach (generateDateRange($startDate, $endDate) as $date) {
    $sheet->setCellValue($column . '2', $date);
    $column++;
}

// Set header for attendance count and percentage
$sheet->setCellValue($column . '2', 'Total Attendance');
$column++;
$sheet->setCellValue($column . '2', 'Attendance Percentage');

// Set data for each row
$row = 3;
while ($attendance = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $attendance['enNo']);
    $sheet->setCellValue('B' . $row, $attendance['rollNo']);
    $sheet->setCellValue('C' . $row, $attendance['sNm']);

    // Set attendance data for each date
    $column = 'D';
    foreach (generateDateRange($startDate, $endDate) as $date) {
        $status = explode(',', $attendance[$date]);
        $attendance_status = '';
        foreach ($status as $s) {
            if ($s != NULL) {
                $attendance_status .= $s . ', ';
            }
        }
        $attendance_status = rtrim($attendance_status, ', ');
        $sheet->setCellValue($column . $row, $attendance_status);
        $column++;
    }

    // Set attendance count and percentage
    $sheet->setCellValue($column . $row, $attendance['attendance_count']);
    $column++;
    $sheet->setCellValue($column . $row, $attendance['attendance_percentage'] . '%');

    $row++;
}

// Clear any output in the output buffer
ob_clean();

// Set the content type header to indicate that an Excel file is being downloaded
header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
header("Content-Disposition: attachment; filename=".$subNm."-".$type."-".$batch.".xlsx");

$writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
$writer->save('php://output');
exit();

?>