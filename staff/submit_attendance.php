<?php
session_start(); // start the session
if (empty($_SESSION['uId']))
{
    header("Location: attendanceForm.php");
    exit;
}
if (!isset( $_POST['attendance']))
{
    header("Location: attendanceForm.php?msg=empty");
    exit();
}

include('../connect.php');

// Get the form data
$subject = $_POST['subject'];
$type = $_POST['type'];
$batch = $_POST['batch'];
$attendance = $_POST['attendance'];

// Get the current date and time
$timestamp = date('Y-m-d H:i:s');

// Build the query to insert the attendance records
$query = "INSERT INTO attendance (enNo, rollNo, subId, timestamp, type, batch, acYear , status)
          VALUES ";
foreach ($attendance as $enNo => $status) {
    // Get the academic year of the student
    $rollNo = mysqli_query($conn, "SELECT rollNo FROM student WHERE enNo = $enNo");
    $rollNo = mysqli_fetch_assoc($rollNo)['rollNo'];
    $academic = mysqli_query($conn, "SELECT acYear FROM student WHERE enNo = $enNo");
    $academic = mysqli_fetch_assoc($academic)['acYear'];
    $query .= "($enNo, $rollNo, $subject, '$timestamp', '$type', $batch, '$academic','$status'),";
}
// Remove the last comma from the query
$query = rtrim($query, ',');

// Execute the query
$result = mysqli_query($conn, $query);

if ($result) {
    header("Location: attendanceForm.php?msg=success");
    exit();
} else {
    echo "Error submitting attendance: " . mysqli_error($conn);
}
?>
