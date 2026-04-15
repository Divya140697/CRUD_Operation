<?php
include 'db.php';

$name = $_POST['name'];
$roll = $_POST['roll'];
$branch = $_POST['branch'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$trip = $_POST['trip'];

$sql = "INSERT INTO students (name, roll, branch, email, contact, trip)
VALUES ('$name','$roll','$branch','$email','$contact','$trip')";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Registered Successfully'); window.location='index.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>