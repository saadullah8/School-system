<?php 
include('../connection.php');
$id = $_GET['id'];
$query = "SELECT * FROM teachers WHERE id='$id'";

$result = mysqli_query($connection, $query);
while($row = mysqli_fetch_array($result)){
    $id = $row['id'];
    $name = $row['name'];
    $email = $row['email'];
    $subject = $row['subject'];
    $phone = $row['phone'];
    $joining = $row['joining'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teachers Form</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>
    <div class="container border p-5 mt-5 rounded shadow">
        <h1 class="text-center">Edit Teacher</h1>
        <form action="edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <label for="name">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="<?php echo $name; ?>">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="<?php echo $email; ?>">

            <label for="phone">Phone</label>
            <input type="number" name="phone" id="phone" class="form-control" value="<?php echo $phone; ?>">

            <label for="subject">Subject</label>
            <input type="text" name="subject" id="subject" class="form-control" value="<?php echo $subject; ?>">
            <label for="joining">Joining</label>
            <input type="text" name="joining" id="joining" class="form-control" value="<?php echo $joining; ?>">
            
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
    $subject = $_POST['subject'];
    $phone = $_POST['phone'];
    $joining = $_POST['joining'];

    $query = "UPDATE teachers SET name='$name', email='$email', subject='$subject', phone='$phone', joining='$joining' WHERE id='$id'";
    $result = mysqli_query($connection, $query);

    echo "<script>alert('Teacher updated successfully'); window.location.href='index.php'; </script>";
}
?>
