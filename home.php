<?php
session_start();
include "config.php";

// Fetch top products by sold and rating
$sql = "SELECT * FROM products ORDER BY sold DESC, rating DESC LIMIT 3";
$result = $conn->query($sql);
$top_products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $top_products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TokoKu - Belanja Online</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-banner">
        <img src="images/banner.jpg" alt="Banner TokoKu" class="hero-image">
        <div class="hero-content">
          <h2>TokoKu – Belanja Mudah, Harga Bersahabat</h2>
          <p>Platform belanja online terpercaya dengan ribuan produk berkualitas tinggi dan pengiriman cepat ke seluruh Indonesia.</p>
          <a href="index.php" class="btn-hero"><i class="fas fa-shopping-cart"></i> Belanja Sekarang</a>
        </div>
      </div>
    </section>

    <!-- Kategori Produk -->
    <section class="categories">
      <h2>Kategori Produk</h2>
      <div class="category-container">
        <div class="category-card">
          <i class="fas fa-tshirt"></i>
          <h3>Fashion</h3>
          <p>Pakaian & Aksesoris</p>
        </div>
        <div class="category-card">
          <i class="fas fa-laptop"></i>
          <h3>Elektronik</h3>
          <p>Gadget & Peralatan</p>
        </div>
        <div class="category-card">
          <i class="fas fa-heart"></i>
          <h3>Kecantikan</h3>
          <p>Perawatan & Kosmetik</p>
        </div>
        <div class="category-card">
          <i class="fas fa-utensils"></i>
          <h3>Makanan</h3>
          <p>Sembako & Camilan</p>
        </div>
      </div>
    </section>

    <!-- Produk Unggulan -->
    <section class="featured-products">
      <h2>Produk Unggulan</h2>
      <div class="produk-container">
        <?php if (!empty($top_products)): ?>
          <?php foreach ($top_products as $index => $product): ?>
            <div class="card">
              <div class="badge"><?php echo $index == 0 ? '🔥 Terlaris' : '⭐ Rekomendasi'; ?></div>
              <img src="images/<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
              <h3><?= $product['name'] ?></h3>
              <p class="harga">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Tidak ada produk tersedia.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- Promo & Diskon -->
    <section class="promo">
      <h2>Promo Spesial</h2>
      <div class="promo-container">
        <div class="promo-card">
          <i class="fas fa-shipping-fast"></i>
          <h3>Gratis Ongkir</h3>
          <p>Untuk semua pembelian di atas Rp 100.000</p>
        </div>
        <div class="promo-card">
          <i class="fas fa-bolt"></i>
          <h3>Flash Sale</h3>
          <p>Diskon hingga 70% - Terbatas!</p>
        </div>
        <div class="promo-card">
          <i class="fas fa-percent"></i>
          <h3>Diskon 50%</h3>
          <p>Pada produk terpilih hari ini</p>
        </div>
      </div>
    </section>

    <!-- Testimoni -->
    <section class="testimonials">
      <h2>Testimoni Pelanggan</h2>
      <div class="testimonial-container">
        <div class="testimonial-card">
          <img src="images/avatar1.jpg" alt="Pelanggan 1" class="avatar">
          <p>"Produk berkualitas dan pengiriman cepat! Sangat puas belanja di TokoKu."</p>
          <h4>- Andi S.</h4>
        </div>
        <div class="testimonial-card">
          <img src="images/avatar2.jpg" alt="Pelanggan 2" class="avatar">
          <p>"Harga terjangkau dan pelayanan ramah. Rekomendasi banget!"</p>
          <h4>- Sari W.</h4>
        </div>
        <div class="testimonial-card">
          <img src="images/avatar3.jpg" alt="Pelanggan 3" class="avatar">
          <p>"Gratis ongkir bikin belanja makin hemat. Terima kasih TokoKu!"</p>
          <h4>- Budi K.</h4>
        </div>
      </div>
    </section>

    <!-- Tentang Kami -->
    <section class="about">
      <h2>Tentang Kami</h2>
      <p>TokoKu adalah platform belanja online terpercaya yang menyediakan produk berkualitas dengan harga terjangkau. Kami berkomitmen memberikan pengalaman belanja terbaik untuk Anda, dengan pengiriman cepat dan dukungan pelanggan 24/7.</p>
    </section>

    <!-- Fitur Kami (existing) -->
    <section class="features">
      <h2>Fitur Kami</h2>
      <div class="feature-container">
        <div class="feature-card">
          <i class="fas fa-truck"></i>
          <h3>Pengiriman Cepat</h3>
          <p>Pengiriman ke seluruh Indonesia dengan jasa terpercaya.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-shield-alt"></i>
          <h3>Aman & Terpercaya</h3>
          <p>Transaksi aman dengan sistem keamanan terbaik.</p>
        </div>
        <div class="feature-card">
          <i class="fas fa-headset"></i>
          <h3>Dukungan 24/7</h3>
          <p>Tim support siap membantu kapan saja.</p>
        </div>
      </div>
    </section>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
