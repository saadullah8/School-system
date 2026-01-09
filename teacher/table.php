<?php
include ('../connection.php');
$query="SELECT * FROM teachers";
$result=mysqli_query($connection,$query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <title>Teacher Management System</title>
</head>
<body>
<?php
include ('../header.php');
?>
<div class="container border bg-info shadow-lg mt-5 p-5">
    <h2 class="text-center text-black">Teachers Data</h2>
    <table class="table table-striped">
        <thead class="thead-secondry">
            <tr>
                <th scope="col">NAME</th>
                <th scope="col">EMAIL</th>
                <th scope="col">SUBJECT</th>
                <th scope="col">PHONE</th>
                <th scope="col">JOINING</th>
                <th scope="col">ACTION</th>
                <th scope="col">ACTION</th>
            </tr>
        </thead>
        <tbody>
<?php
while($row=mysqli_fetch_array($result)){
    ?>
    <tr>
        <td><?php echo $row['name'];?></td>
        <td><?php echo $row['email'];?></td>
        <td><?php echo $row['subject'];?></td>
        <td><?php echo $row['phone'];?></td>
        <td><?php echo $row['joining'];?></td>
        <td><a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary">Edit</a></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a></td>
    </tr>
    <?php
}
?>
        </tbody>
    </table>
</div>
</body>
</html>
