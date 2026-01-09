<?php 
include('../connection.php');
$id = $_GET['id'];
$query = "SELECT * FROM students WHERE id='$id'";

$result = mysqli_query($connection, $query);
while($row = mysqli_fetch_array($result)){
    $id = $row['id'];
    $name = $row['name'];
    $email = $row['email'];
    $class = $row['class'];
    $rollno = $row['rollno'];
    $addate = $row['addate'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Students Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="container border p-5 mt-5 rounded shadow">
        <h1 class="text-center">Edit Students</h1>
        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo $name; ?>">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?php echo $email; ?>">

            <label for="class">Class</label>
            <input type="number" name="class" id="class" class="form-control" value="<?php echo $class; ?>">

            <label for="rollno">Roll Number</label>
            <input type="number" name="rollno" id="rollno" class="form-control" value="<?php echo $rollno; ?>">
            <label for="addate">Admission Date</label>
            <input type="date" name="addate" id="addate" class="form-control" value="<?php echo $addate; ?>">
            
            <input type="submit" name="submit" value="Update" class="btn btn-primary mt-3"> 
            <a href="index.php" class="btn btn-success">Back</a>
        </form>
    </div>
</body>
</html>

<?php 
if(isset($_POST['submit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $class = $_POST['class'];
    $rollno = $_POST['rollno'];
    $addate = $_POST['addate'];

    $query = "UPDATE students SET name='$name', email='$email', `class`='$class', rollno='$rollno', addate='$addate' WHERE id='$id'";
    $result = mysqli_query($connection, $query);

    if($result){
        echo "<script>alert('Student updated successfully'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($connection) . "');</script>";
    }
}
?>

