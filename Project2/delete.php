<?php
include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE id=$id";

if ($conn->query($sql)) {
    echo "Deleted successfully!";
}

header("Location: index.php");
exit();