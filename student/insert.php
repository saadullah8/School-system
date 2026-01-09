<?php
include('../connection.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Insert Students Data</title>
</head>
<body>
  <?php 
    include('../header.php');
  ?>

  <div class="container mt-5 p-4 border bg-success rounded shadow-lg">
    <h2 class="text-center mb-4">Insert Students Data</h2>
    <form method="POST" action="insert.php">
      <div class="mb-3">
        <label for="name" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="name" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email" required>
      </div>

      <div class="mb-3">
        <label for="class" class="form-label">Class</label>
        <input type="number" class="form-control" name="class" id="class" required>
      </div>

      <div class="mb-3">
        <label for="rollno" class="form-label">Roll Number</label>
        <input type="number" class="form-control" name="rollno" id="rollno" required>
      </div>

      <div class="mb-3">
        <label for="addate" class="form-label">Admission Date</label>
        <input type="date" class="form-control" name="addate" id="addate" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">Back</a>
        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $class = $_POST['class'];
  $rollno = $_POST['rollno'];
  $addate = $_POST['addate'];

  $query = "INSERT INTO students(name, email, class, rollno, addate) VALUES ('$name', '$email', '$class', '$rollno', '$addate')";
  $result = mysqli_query($connection, $query);

  if($result){
    echo "<script>alert('Data inserted successfully'); window.location.href='index.php';</script>";
  } else {
    echo "<script>alert('Error inserting data');</script>";
  }
}
?>
