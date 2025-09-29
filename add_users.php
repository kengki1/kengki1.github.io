<?php
include "config.php";

$sql = "
INSERT IGNORE INTO users (username, password, role) VALUES
('admin', MD5('admin'), 'admin'),
('pelanggan', MD5('123'), 'pelanggan');
";

if ($conn->query($sql) === TRUE) {
    echo "Users added successfully.\n";
} else {
    echo "Error: " . $conn->error . "\n";
}

$conn->close();
?>
