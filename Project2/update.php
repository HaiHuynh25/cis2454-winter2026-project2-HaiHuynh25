<?php
include "db.php";

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    $sql = "UPDATE users 
            SET name='$name', email='$email', age='$age'
            WHERE id=$id";

    if ($conn->query($sql)) {
        echo "Updated successfully!";
    }
}

$result = $conn->query("SELECT * FROM users WHERE id=$id");
$row = $result->fetch_assoc();
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?= $row['name'] ?>"><br>
    Email: <input type="email" name="email" value="<?= $row['email'] ?>"><br>
    Age: <input type="number" name="age" value="<?= $row['age'] ?>"><br>
    <button type="submit" name="update">Update</button>
</form>