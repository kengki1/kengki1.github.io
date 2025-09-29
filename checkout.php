<?php
session_start();
include "config.php";

// Redirect if not logged in or cart is empty
if (!isset($_SESSION['user']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: login.php");
    exit;
}

// Calculate total
$total = 0;
$cart_items = [];
$product_ids = array_keys($_SESSION['cart']);
$ids_string = implode(',', $product_ids);
$sql = "SELECT * FROM products WHERE id IN ($ids_string)";
$result = $conn->query($sql);
while ($row = $result->fetch_assoc()) {
    $quantity = $_SESSION['cart'][$row['id']];
    $subtotal = $row['price'] * $quantity;
    $total += $subtotal;
    $cart_items[] = [
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'quantity' => $quantity,
        'subtotal' => $subtotal
    ];
}

// Handle checkout
if (isset($_POST['checkout'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $address = $conn->real_escape_string($_POST['address']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $payment_method = $conn->real_escape_string($_POST['payment_method']);

    // Insert order
    $user_id = $_SESSION['user']['id'];
    $sql_order = "INSERT INTO orders (user_id, total, status) VALUES ($user_id, $total, 'pending')";
    if ($conn->query($sql_order) === TRUE) {
        $order_id = $conn->insert_id;

        // Insert order items
        foreach ($cart_items as $item) {
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, {$item['id']}, {$item['quantity']}, {$item['price']})";
            $conn->query($sql_item);
        }

        // Clear cart
        unset($_SESSION['cart']);

        // Redirect to success page or show success message
        $success = "Pesanan berhasil dibuat! ID Pesanan: $order_id";
    } else {
        $error = "Gagal membuat pesanan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Checkout - TokoKu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="home.html" class="logo"><i class="fas fa-shopping-bag"></i> TokoKu</a>
    <nav>
      <a href="home.html"><i class="fas fa-home"></i> Beranda</a>
      <a href="index.php"><i class="fas fa-box"></i> Produk</a>
      <a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a>
      <a href="profile.php"><i class="fas fa-user"></i> Profil</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?= $_SESSION['user']['username'] ?>)</a>
    </nav>
  </header>

  <main>
    <h2>Formulir Checkout</h2>
    <?php if (isset($success)): ?>
      <p class="success"><?= $success ?></p>
      <a href="index.php">Kembali ke Beranda</a>
    <?php elseif (isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php else: ?>
      <div class="checkout-form">
        <h3>Ringkasan Pesanan</h3>
        <table class="tabel-cart">
          <thead>
            <tr>
              <th>Produk</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart_items as $item): ?>
              <tr>
                <td><?= $item['name'] ?></td>
                <td><?= $item['quantity'] ?></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2"><strong>Total</strong></td>
              <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
            </tr>
          </tfoot>
        </table>

        <form method="post">
          <label>Nama Lengkap:</label>
          <input type="text" name="name" required>

          <label>Alamat Pengiriman:</label>
          <textarea name="address" required></textarea>

          <label>Nomor Telepon:</label>
          <input type="tel" name="phone" required>

          <label>Metode Pembayaran:</label>
          <select name="payment_method" required>
            <option value="transfer">Transfer Bank</option>
            <option value="cod">Bayar di Tempat</option>
          </select>

          <button type="submit" name="checkout">Konfirmasi Pesanan</button>
        </form>
      </div>
    <?php endif; ?>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
