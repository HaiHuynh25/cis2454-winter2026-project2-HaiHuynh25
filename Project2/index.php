<?php

include "db.php";


$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <style>
        table, th, td { border: 1px solid black; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>

    <h2>User List</h2>
    
    <a href="create.php">Add New User</a>
    <br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td>" . $row['name'] . "</td>"; 
                    echo "<td>" . $row['email'] . "</td>";
                    echo "<td>" . $row['age'] . "</td>";
                    echo "<td>
                            <a href='update.php?id=" . $row['id'] . "'>Edit</a> | 
                            <a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No users found. <a href='create.php'>Add one now!</a></td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>