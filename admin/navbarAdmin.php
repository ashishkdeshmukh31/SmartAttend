<head>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<nav class="navbar navbar-expand-lg navbar navbar-dark bg-dark">
  <a class="navbar-brand" href="">Hello <?php echo $_SESSION['name'] ?> !!!</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-users"></i> Staff
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="../admin/addUser.php"><i class="fas fa-user-plus"></i> Add user</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="../admin/modifyUser.php"><i class="fas fa-user-edit"></i> Modify</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-book"></i> Subject
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="../admin/addSub.php"><i class="fas fa-plus"></i> Add sub</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="../admin/modifySub.php"><i class="fas fa-edit"></i> Modify</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-chalkboard-teacher"></i> Allocation
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="../admin/allocateSub.php"><i class="fas fa-hand-pointer"></i> Allocate sub</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="../admin/modifyAllocation.php"><i class="fas fa-edit"></i> Modify</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user-graduate"></i> Student
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="../admin/addStudent.php"><i class="fas fa-user-plus"></i> Add student</a>
          <a class="dropdown-item" href="#"><i class="fas fa-graduation-cap"></i> Update Sem & AcedmicYear</a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item" href="../admin/modifyStudent.php"><i class="fas fa-user-edit"></i> Modify</a>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="https://drive.google.com/u/0/uc?id=1IL3m_1xPgkbmIOXXAPys9hjq_0E2OWJU&export=download"><i class="fas fa-download"></i> Download Our App</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="../admin/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </li>
    </ul>
  </div>
</nav>