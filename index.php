<?php
include 'db.php';

if(isset($_POST['submit'])){
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $course = $_POST['course'];

    $sql = "INSERT INTO users (firstname,lastname,course) VALUES ('$firstname', '$lastname', '$course')";
    if(mysqli_query($conn, $sql));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="jisoo.css">
</head>
<body>
    <div class="box">
    <form method="post">
        <h2>Register</h2>
        <label><i class="bi bi-person"></i></label>
        <input type="text" name="fname" placeholder="Firstname" required><br><br>
        <label><i class="bi bi-person"></i></label>
        <input type="text" name="lname" placeholder="Lastname" required><br><br>
        <label><i class="bi bi-book"></i></label>
        <input type="text" name="course" placeholder="Course" required><br><br>
        <input type="submit" name="submit" value="Submit"><br><br>
        <a href="view.php">Registered Users</a>
            <a href="index.html"><i class="bi bi-twitter-x"></i></a>
    </form>
    </div>
</body>
</html>