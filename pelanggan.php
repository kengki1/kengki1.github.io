<?php
session_start();
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pelanggan') {
  header("Location: login.php");
  exit;
}

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    $success = "Produk ditambahkan ke keranjang!";
}

// Fetch products
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Fetch user's orders
$user_id = $_SESSION['user']['id'];
$sql_orders = "SELECT o.id, o.total, o.status, o.created_at FROM orders o WHERE o.user_id = $user_id ORDER BY o.created_at DESC";
$orders = $conn->query($sql_orders);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Pelanggan - TokoKu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <h2>Selamat datang, <?= $_SESSION['user']['username'] ?> 👋</h2>

    <?php if (isset($success)): ?>
      <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <h3>Produk Tersedia</h3>
    <div class="produk-container">
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <div class="card">
            <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
            <h3><?= $row['name'] ?></h3>
            <p><?= $row['description'] ?></p>
            <p class="harga">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
            <form method="post">
              <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
              <input type="number" name="quantity" value="1" min="1" style="width: 50px;">
              <button type="submit" name="add_to_cart">Tambah ke Keranjang</button>
            </form>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Tidak ada produk tersedia.</p>
      <?php endif; ?>
    </div>

    <h3>Riwayat Pesanan</h3>
    <?php if ($orders->num_rows > 0): ?>
      <table class="tabel-cart">
        <thead>
          <tr>
            <th>ID Pesanan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($order = $orders->fetch_assoc()): ?>
            <tr>
              <td><?= $order['id'] ?></td>
              <td>Rp <?= number_format($order['total'], 0, ',', '.') ?></td>
              <td><?= ucfirst($order['status']) ?></td>
              <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>Anda belum memiliki pesanan.</p>
    <?php endif; ?>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
