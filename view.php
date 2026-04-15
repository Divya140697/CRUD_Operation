<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View Students</title>
</head>
<body>

<h2>Student List</h2>

<table border="1" cellpadding="10">
<tr>
<th>ID</th><th>Name</th><th>Roll</th><th>Branch</th>
<th>Email</th><th>Contact</th><th>Trip</th><th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['roll']}</td>
    <td>{$row['branch']}</td>
    <td>{$row['email']}</td>
    <td>{$row['contact']}</td>
    <td>{$row['trip']}</td>
    <td>
        <a href='edit.php?id={$row['id']}'>Edit</a> |
        <a href='delete.php?id={$row['id']}'>Delete</a>
    </td>
    </tr>";
}
?>

</table>

<br>
<a href="index.php">Back</a>

</body>
</html>