<?php
include "config.php";

$username = 'pelanggan';
$password = md5('123');

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Login successful for pelanggan/123\n";
    $user = $result->fetch_assoc();
    print_r($user);
} else {
    echo "Login failed for pelanggan/123\n";
}

$username2 = 'admin';
$password2 = md5('admin');

$sql2 = "SELECT * FROM users WHERE username='$username2' AND password='$password2'";
$result2 = $conn->query($sql2);

if ($result2->num_rows > 0) {
    echo "Login successful for admin/admin\n";
    $user2 = $result2->fetch_assoc();
    print_r($user2);
} else {
    echo "Login failed for admin/admin\n";
}

$conn->close();
?>
