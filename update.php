<?php
include 'db.php';

$id = $_POST['id'];
$name = $_POST['name'];
$roll = $_POST['roll'];
$branch = $_POST['branch'];
$email = $_POST['email'];
$contact = $_POST['contact'];

mysqli_query($conn, "UPDATE students SET
name='$name',
roll='$roll',
branch='$branch',
email='$email',
contact='$contact'
WHERE id=$id");

header("Location: view.php");
?>