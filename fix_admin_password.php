<?php
include "config.php";

$username = 'admin';
$password = md5('admin');

$sql = "UPDATE users SET password = '$password' WHERE username = '$username'";

if ($conn->query($sql) === TRUE) {
    echo "Admin password updated successfully to MD5('admin').\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
