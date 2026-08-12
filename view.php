<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registered Users</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background-color: beige;
            margin: 0;
            padding: 20px;
        }

        .pogi{
          display: flex;
          justify-content: center;
          align-items: center;
          min-height: 100vh;
          flex-direction: column;
        }

        h2{
            font-size: 32px;
            margin-bottom: 20px;
            font-family
        }

        th, td {
            padding: 15px;
            text-align: center;
        }

        .puta {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 15px;
        }

         table {
            width: 70%;
            border-collapse: collapse;
            margin-top: 3px;
        }

        table, th, td {
            border: 1px solid black;
        }

        .btn {
            padding: 6px 15px;
            text-decoration: none;
            color: white;
            border-radius: 3px;
            font-size: 14px;
            margin: 0 5px;
        }
        .btn-edit { background-color: #007bff; }
        .btn-delete { background-color: #dc3545; }
    </style>
</head>
<body>
    <div class="pogi">
        <a href="registration.php" class="puta">Add New User</a>
        <h2>Registered Users</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Address (P/M/B)</th>
                <th>Action</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM users");
            while($row = mysqli_fetch_assoc($result)){
            ?>
             <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['firstname']; ?></td>
                <td><?= $row['lastname']; ?></td>
                <td><?= $row['course']; ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-delete">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>