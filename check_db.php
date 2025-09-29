<?php
include "config.php";

echo "=== USERS ===\n";
$sql_users = "SELECT id, username, role FROM users";
$result_users = $conn->query($sql_users);
if ($result_users->num_rows > 0) {
    while($row = $result_users->fetch_assoc()) {
        echo "ID: " . $row["id"] . ", Username: " . $row["username"] . ", Role: " . $row["role"] . "\n";
    }
} else {
    echo "No users found.\n";
}

echo "\n=== PRODUCTS ===\n";
$sql_products = "SELECT id, name, image, rating, sold, location FROM products";
$result_products = $conn->query($sql_products);
if ($result_products->num_rows > 0) {
    while($row = $result_products->fetch_assoc()) {
        echo "ID: " . $row["id"] . ", Name: " . $row["name"] . ", Image: " . $row["image"] . ", Rating: " . $row["rating"] . ", Sold: " . $row["sold"] . ", Location: " . $row["location"] . "\n";
    }
} else {
    echo "No products found.\n";
}

$conn->close();
?>
