<?php
include 'db.php';

$id = $_GET['id'];

if(isset($_POST['submit'])){
    $firstname = $_POST['fname'];
    $lastname = $_POST['lname'];
    $course = $_POST['course'];

    $sql = "UPDATE users SET firstname='$firstname', lastname='$lastname', course='$course' WHERE id='$id'";
    if(mysqli_query($conn, $sql)){
        header('Location: view.php');
        exit();
    }
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <style>
        body {
            background-color: beige;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .rapsopoge {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }

        h2 {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .poge {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="rapsopoge">
        <h2>Edit User</h2>
        <form method="post" class="mt-4" style="max-width: 500px;">
            <div class="mb-3">
                <label class="form-label">Firstname</label>
                <input type="text" name="fname" class="form-control" value="<?= $user['firstname']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Lastname</label>
                <input type="text" name="lname" class="form-control" value="<?= $user['lastname']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Course</label>
                <input type="text" name="course" class="form-control" value="<?= $user['course']; ?>" required>
            </div>
            <div class="poge">
            <input type="submit" name="submit" value="Update" class="btn btn-primary">
            <a href="view.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>