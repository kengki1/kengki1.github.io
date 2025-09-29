<?php
session_start();
include "config.php";

// Handle add product (for admin)
if (isset($_POST['add_product']) && isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $sold = intval($_POST['sold']);
    $location = $conn->real_escape_string($_POST['location']);

    if ($price <= 0) {
        $error = "Harga harus lebih besar dari 0.";
    } elseif ($rating < 0 || $rating > 5) {
        $error = "Rating harus antara 0 dan 5.";
    } elseif ($sold < 0) {
        $error = "Jumlah terjual harus positif.";
    } else {
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO products (name, description, price, image, rating, sold, location) VALUES ('$name', '$description', $price, '$image_name', $rating, $sold, '$location')";
                if ($conn->query($sql) === TRUE) {
                    $success = "Produk berhasil ditambahkan!";
                    header("Location: index.php");
                    exit;
                } else {
                    $error = "Gagal menambahkan produk ke database: " . $conn->error;
                }
            } else {
                $error = "Gagal mengupload gambar.";
            }
        } else {
            $error = "File yang dipilih bukan gambar.";
        }
    }
}

// Fetch products from database
$sql = "SELECT * FROM products";
$result = $conn->query($sql);

// Handle add to cart
if (isset($_POST['add_to_cart']) && isset($_SESSION['user'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Check if cart exists in session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Add or update item in cart
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>TokoKu - Belanja Online</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <h2>Produk Kami</h2>

    <?php if (isset($success)): ?>
      <p class="success"><?= $success ?></p>
    <?php endif; ?>
    <?php if (isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
      <button id="add-product-btn" class="btn-primary floating-btn">
        <i class="fas fa-plus"></i> Tambah Produk
      </button>
      <div id="add-product-form" style="display: none;">
        <h3>Tambah Produk Baru</h3>
        <form method="post" enctype="multipart/form-data" class="checkout-form">
          <label>Nama Produk:</label>
          <input type="text" name="name" required>

          <label>Deskripsi:</label>
          <textarea name="description" required></textarea>

          <label>Harga:</label>
          <input type="number" name="price" step="0.01" required>

          <label>Gambar Produk:</label>
          <input type="file" name="image" accept="image/*" required>

          <label>Rating:</label>
          <input type="number" name="rating" step="0.1" min="0" max="5" value="4.5" required>

          <label>Jumlah Terjual:</label>
          <input type="number" name="sold" min="0" value="120" required>

          <label>Lokasi:</label>
          <input type="text" id="location" name="location" value="Jakarta" required>
          <button type="button" onclick="getLocation()">Get My Location</button>

          <button type="submit" name="add_product">Tambah Produk</button>
          <button type="button" onclick="hideForm()">Batal</button>
        </form>
      </div>
    <?php endif; ?>

    <div class="produk-container">
      <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <?php 
            $rating = $row['rating'] ?? 4.5;
            $sold = $row['sold'] ?? 120;
            $location = $row['location'] ?? 'Jakarta';
          ?>
          <div class="card" onclick="toggleCard(this)">
            <div class="badge">Gratis Ongkir</div>
            <img src="images/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
            <h3><?= $row['name'] ?></h3>
            <p class="description"><?= $row['description'] ?></p>
            <div class="rating">
              <span class="stars"><?= str_repeat('★', (int)$rating) . str_repeat('☆', 5 - (int)$rating) ?></span> <span class="rating-text">(<?= $rating ?>)</span>
            </div>
            <div class="sold">Terjual <?= $sold ?>+</div>
            <p class="harga">Rp <?= number_format($row['price'], 0, ',', '.') ?></p>
            <div class="location">
              <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($location) ?>" target="_blank" style="color: inherit; text-decoration: none;">
                <i class="fas fa-map-marker-alt"></i> <?= $location ?>
              </a>
            </div>
            <?php if (isset($_SESSION['user'])): ?>
              <form method="post" onclick="event.stopPropagation()">
                <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
                <input type="number" name="quantity" value="1" min="1" style="width: 50px;">
                <button type="submit" name="add_to_cart">Tambah ke Keranjang</button>
              </form>
            <?php else: ?>
              <p><a href="login.php" onclick="event.stopPropagation()">Login untuk membeli</a></p>
            <?php endif; ?>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Tidak ada produk tersedia.</p>
      <?php endif; ?>
    </div>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
  <script>
    if (document.getElementById('add-product-btn')) {
      document.getElementById('add-product-btn').addEventListener('click', function() {
        document.getElementById('add-product-form').style.display = 'block';
        this.style.display = 'none';
      });
    }

    function hideForm() {
      document.getElementById('add-product-form').style.display = 'none';
      document.getElementById('add-product-btn').style.display = 'block';
    }

    function getLocation() {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
      } else {
        alert("Geolocation is not supported by this browser.");
      }
    }

    function showPosition(position) {
      const lat = position.coords.latitude;
      const lng = position.coords.longitude;
      fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
        .then(response => response.json())
        .then(data => {
          const address = data.display_name || `${lat}, ${lng}`;
          document.getElementById('location').value = address;
        })
        .catch(error => {
          console.error('Error:', error);
          document.getElementById('location').value = `${lat}, ${lng}`;
        });
    }

    function showError(error) {
      switch(error.code) {
        case error.PERMISSION_DENIED:
          alert("User denied the request for Geolocation.");
          break;
        case error.POSITION_UNAVAILABLE:
          alert("Location information is unavailable.");
          break;
        case error.TIMEOUT:
          alert("The request to get user location timed out.");
          break;
        case error.UNKNOWN_ERROR:
          alert("An unknown error occurred.");
          break;
      }
    }
  </script>
</body>
</html>
