<?php
session_start();
include "config.php";

// Handle cart updates
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit;
}

// Handle item removal
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit;
}

// Calculate total
$total = 0;
$cart_items = [];
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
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
            'image' => $row['image'],
            'price' => $row['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Keranjang Belanja - TokoKu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <h2>Isi Keranjang</h2>
    <?php if (!empty($cart_items)): ?>
      <form method="post">
        <table class="tabel-cart">
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart_items as $item): ?>
              <tr>
                <td><img src="images/<?= $item['image'] ?>" alt="<?= $item['name'] ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"></td>
                <td><?= $item['name'] ?></td>
                <td>Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                <td><input type="number" name="quantity[<?= $item['id'] ?>]" value="<?= $item['quantity'] ?>" min="1" style="width: 60px;"></td>
                <td>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                <td><a href="cart.php?remove=<?= $item['id'] ?>" class="hapus" onclick="return confirm('Yakin hapus item ini dari keranjang?')">Hapus</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="4"><strong>Total</strong></td>
              <td><strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></td>
              <td></td>
            </tr>
          </tfoot>
        </table>
        <button type="submit" name="update_cart">Update Keranjang</button>
        <a href="checkout.php" class="btn-checkout"><i class="fas fa-credit-card"></i> Checkout Sekarang</a>
      </form>
    <?php else: ?>
      <p>Keranjang Anda kosong. <a href="index.php">Belanja sekarang</a></p>
    <?php endif; ?>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
