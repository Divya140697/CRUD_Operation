<!DOCTYPE html>
<html>
<head>
    <title>Trip Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="card">
        <h2>🎓 Trip Registration</h2>

        <form action="submit.php" method="POST">

            <input type="text" name="name" placeholder="Full Name" required>
            <input type="text" name="roll" placeholder="Roll Number" required>
            <input type="text" name="branch" placeholder="Branch" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="contact" placeholder="Contact Number" required>

            <select name="trip">
                <option value="">Select Trip</option>
                <option>Goa</option>
                <option>Manali</option>
                <option>Jaipur</option>
            </select>

            <button type="submit">Register</button>

        </form>

        <a href="view.php" class="link">View Students</a>
    </div>

</div>

</body>
</html>