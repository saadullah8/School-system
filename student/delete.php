<?php
include ('../connection.php');
$id=$_GET['id'];
$query="DELETE FROM students WHERE id='$id'";
$result=mysqli_query($connection,$query);
if($result)
{
    echo"<script>alert('data is deleted successfully');window.location.href='index.php';</script>";
}
else{
    echo"<script>alert('data is not deleted');window.location.href='index.php';</script>";
}
?>
