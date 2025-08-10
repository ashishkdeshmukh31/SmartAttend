<?php
session_start(); // start the session
if (!isset($_SESSION['name'])) { // Check if user is not logged in
    header("Location:../index.php"); // Redirect to index page
    exit();
}
include('../connect.php');
$result = mysqli_query($conn, "select * from subjects where flag='Y'");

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

    <title>Subject Data</title>
</head>

<body>
    <?php include('navbarAdmin.php'); ?>
    <table class="table table-responsive-sm">
        <thead>
            <tr>
                <th>subId</th>
                <th>subCode</th>
                <th>subName</th>
                <th>class</th>
                <th>sem</th>
                <th>flag</th>
                <th>action</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['subId']; ?></td>
                    <td><?php echo $row['subCode']; ?></td>
                    <td><?php echo $row['subName']; ?></td>
                    <td><?php echo $row['class']; ?></td>
                    <td><?php echo $row['sem']; ?></td>
                    <td><?php echo $row['flag']; ?></td>
                    <td>
                        <a class="btn btn-primary btn-sm" href="editSub.php?subId=<?php echo $row['subId']; ?>">Edit</a>
                    </td>
                    <td>
                        <a class="btn btn-danger btn-sm" href="deleteSub.php?subId=<?php echo $row['subId']; ?>">Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
</body>

</html>