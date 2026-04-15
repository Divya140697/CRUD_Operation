<?php
$conn = mysqli_connect("localhost", "root", "", "trip_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>