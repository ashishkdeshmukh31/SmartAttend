<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="">Hello <?php echo $_SESSION['name'] ?> !!!</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item">
        <a class="nav-link" href="attendanceForm.php"><i class="fas fa-clipboard-list"></i> Take Attendance</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="attendanceReport.php"><i class="fas fa-chart-bar"></i> Report</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="https://drive.google.com/u/0/uc?id=1IL3m_1xPgkbmIOXXAPys9hjq_0E2OWJU&export=download"><i class="fas fa-download"></i> Download Our App</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Log Out</a>
      </li>
    </ul>
  </div>
</nav>