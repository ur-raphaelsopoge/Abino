<?php
include "db.php";

if(isset($_POST['save'])) {
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $lastname = $_POST['lastname'];
    $province = $_POST['province'];
    $municipality = $_POST['municipality'];
    $barangay = $_POST['barangay'];

    $sql = "INSERT INTO users (firstname, middlename, lastname, province, municipality, barangay) 
            VALUES ('$firstname', '$middlename', '$lastname', '$province', '$municipality', '$barangay')";
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="jihyo.css">
</head>
<body>
        <div class="sidebar">
            <h3>Welcome</h3>
            <div class="nav-links">
                <a href="registration.php" class="active">Register</a>
                <a href="view.php">View Users</a>
            </div>
        </div>
        <div class="main">
            <div class="form-container">
                <h2>Registration Form</h2>
                <form method="POST">
                    <div class="grid-form">
                        <div class="form-group"><label>Firstname</label><input type="text" name="firstname" required></div>
                        <div class="form-group"><label>Middlename</label><input type="text" name="middlename" required></div>
                        <div class="form-group"><label>Lastname</label><input type="text" name="lastname" required></div>
                        <div class="form-group"><label>Province</label><input type="text" name="province" required></div>
                        <div class="form-group"><label>Municipality</label><input type="text" name="municipality" required></div>
                        <div class="form-group"><label>Barangay</label><input type="text" name="barangay" required></div>
                        <button type="submit" name="save">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>