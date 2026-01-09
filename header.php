<nav class="navbar navbar-expand-lg navbar-light bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">
      School Management System
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/dsp/home.php">
            Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/dsp/teacher/table.php">
            Teachers
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/dsp/student/index.php">
            Students
          </a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Management
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="/dsp/teacher/insert.php">Add Teacher</a></li>
            <li><a class="dropdown-item" href="/dsp/student/insert.php">Add Student</a></li>
        </li>
    </div>
  </div>
</nav>