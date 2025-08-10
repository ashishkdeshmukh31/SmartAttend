<?php
session_start();

if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
}
// Connect to the database using PDO
include('../connect.php');

try {
    // Check if a file was uploaded
    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        // Open the uploaded file for reading
        $file = fopen($_FILES['file']['tmp_name'], 'r');

        // Read the data from the file
        while (($data = fgetcsv($file, 1000, ',')) !== false) {
            // Check if the record already exists in the database
            $stmt = $conn->prepare("SELECT COUNT(*) FROM student WHERE enNo = ?");
            $stmt->bind_param("s", $data[0]);
            $stmt->execute();
            $stmt->store_result();
            $stmt->bind_result($count);
            $stmt->fetch();

            if ($count > 0) {
                // If record exists, update the existing record
                $stmt = $conn->prepare("UPDATE student SET rollNo = ?, sNm = ?, sem = ?, acYear = ?, batch = ?, flag = ? WHERE enNo = ?");
                $stmt->bind_param("sssssss", $data[1], $data[2], $data[3], $data[4], $data[5], $data[6], $data[0]);
                $stmt->execute();
                $stmt->store_result();

                $updated[] = array(
                    'enNo' => $data[0],
                    'rollNo' => $data[1],
                    'sNm' => $data[2],
                    'sem' => $data[3],
                    'acYear' => $data[4],
                    'batch' => $data[5],
                    'flag' => $data[6]
                );
            } else {
                // If record does not exist, insert a new record
                $stmt = $conn->prepare("INSERT INTO student (enNo, rollNo, sNm, sem, acYear, batch, flag) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sssssss", $data[0], $data[1], $data[2], $data[3], $data[4], $data[5], $data[6]);
                $stmt->execute();
                $stmt->store_result();

                $inserted[] = array(
                    'enNo' => $data[0],
                    'rollNo' => $data[1],
                    'sNm' => $data[2],
                    'sem' => $data[3],
                    'acYear' => $data[4],
                    'batch' => $data[5],
                    'flag' => $data[6]
                );
            }
        }

        // Close the file
        fclose($file);

        // Provide feedback to the user
        $_SESSION['status'] = "Data was successfully inserted into the database.";
    } elseif (isset($_POST['submit'])) {
        $_SESSION['status'] = "Error uploading file.";
    }
} catch (Exception $e) {
    $_SESSION['status'] = "Error: " . $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Add Students</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>

<body>
<?php include('navbarAdmin.php'); ?>
    <div class="container-fluid h-100" style="margin-top: 5%;">
        <div class="row justify-content-center align-items-center h-100">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center">Upload Excel File</h2>
                    </div>
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label for="file">Choose Excel File:</label>
                                <input type="file" class="form-control-file" id="file" name="file">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block">Upload</button>
                        </form>
                    </div>
                    <?php
                    if (isset($_SESSION['status'])) {
                        echo '<div class="alert alert-success" role="alert">';
                        echo $_SESSION['status'];
                        unset($_SESSION['status']);
                    }
                    ?>
                </div>
                <?php
                if (!empty($updated)) {
                    echo '<h4><br><center>Updated Records</center></h4>';
                    echo '<div class="table-responsive-sm">';
                    echo '<table class="table">';
                    echo '<thead><tr><th>Enrollment Number</th><th>Roll Number</th><th>Name</th><th>Semester</th><th>Academic Year</th><th>Batch</th><th>Flag</th></tr></thead>';
                    echo '<tbody>';
                    foreach ($updated as $record) {
                        echo '<tr><td>' . $record['enNo'] . '</td><td>' . $record['rollNo'] . '</td><td>' . $record['sNm'] . '</td><td>' . $record['sem'] . '</td><td>' . $record['acYear'] . '</td><td>' . $record['batch'] . '</td><td>' . $record['flag'] . '</td></tr>';
                    }
                    echo '</tbody></table></div>';
                }
                if (!empty($inserted)) {
                    echo '<hr><h4><br><center>Inserted Records</center></h4>';
                    echo '<div class="table-responsive-sm">';
                    echo '<table class="table">';
                    echo '<thead><tr><th>Enrollment Number</th><th>Roll Number</th><th>Name</th><th>Semester</th><th>Academic Year</th><th>Batch</th><th>Flag</th></tr></thead>';
                    echo '<tbody>';
                    foreach ($inserted as $record) {
                        echo '<tr><td>' . $record['enNo'] . '</td><td>' . $record['rollNo'] . '</td><td>' . $record['sNm'] . '</td><td>' . $record['sem'] . '</td><td>' . $record['acYear'] . '</td><td>' . $record['batch'] . '</td><td>' . $record['flag'] . '</td></tr>';
                    }
                    echo '</tbody></table></div>';
                }
                ?>
            </div>
        </div>
    </div>
    <?php include('../footer.php');?>
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>

</html>