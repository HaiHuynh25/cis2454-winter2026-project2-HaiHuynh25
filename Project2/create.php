<?php
include "db.php";

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];

    // Use a prepared statement for security
    $stmt = $conn->prepare("INSERT INTO users (name, email, age) VALUES (?, ?, ?)");
    
    // "ssi" means: string, string, integer
    $stmt->bind_param("ssi", $name, $email, $age);

    if ($stmt->execute()) {
        // Successfully added, now send the user back to the list
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
?>

<h2>Add New User</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Email: <input type="email" name="email" required><br>
    Age: <input type="number" name="age" required><br>
    <button type="submit" name="submit">Add User</button>
</form>
<br>
<a href="index.php">Back to List</a>