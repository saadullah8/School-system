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
  <title>Insert Teacher Data</title>
</head>
<body>
  <?php 
    include('../header.php');
  ?>

  <div class="container mt-5 p-4 border bg-success rounded shadow-lg">
    <h2 class="text-center mb-4">Insert Teacher Data</h2>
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
        <label for="subject" class="form-label">Subject</label>
        <input type="text" class="form-control" name="subject" id="subject" required>
      </div>

      <div class="mb-3">
        <label for="phone" class="form-label">Phone</label>
        <input type="number" class="form-control" name="phone" id="phone" required>
      </div>

      <div class="mb-3">
        <label for="joining" class="form-label">Joining Date</label>
        <input type="date" class="form-control" name="joining" id="joining" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="table.php" class="btn btn-secondary">Back</a>
        <button type="submit" name="submit" class="btn btn-danger">Submit</button>
      </div>
    </form>
  </div>

</body>
</html>

<?php
if(isset($_POST['submit'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $subject = $_POST['subject'];
  $phone = $_POST['phone'];
  $joining = $_POST['joining'];

  $query = "INSERT INTO teachers (name, email, subject, phone, joining) VALUES ('$name', '$email', '$subject', '$phone', '$joining')";
  $result = mysqli_query($connection, $query);

  if($result){
    echo "<script>alert('Data inserted successfully'); window.location.href='table.php';</script>";
  } else {
    echo "<script>alert('Error inserting data');</script>";
  }
}
?>
