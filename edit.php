<?php
include 'db.php';
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<form action="update.php" method="POST">
<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
<input type="text" name="roll" value="<?php echo $row['roll']; ?>"><br>
<input type="text" name="branch" value="<?php echo $row['branch']; ?>"><br>
<input type="email" name="email" value="<?php echo $row['email']; ?>"><br>
<input type="text" name="contact" value="<?php echo $row['contact']; ?>"><br>

<button type="submit">Update</button>
</form>