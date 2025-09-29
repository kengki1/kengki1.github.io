<?php
session_start();
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

// Handle add product
if (isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']); // Validasi harga sebagai float
    $rating = floatval($_POST['rating']);
    $sold = intval($_POST['sold']);
    $location = $conn->real_escape_string($_POST['location']);

    // Validasi harga
    if ($price <= 0) {
        $error = "Harga harus lebih besar dari 0.";
    } elseif ($rating < 0 || $rating > 5) {
        $error = "Rating harus antara 0 dan 5.";
    } elseif ($sold < 0) {
        $error = "Jumlah terjual harus positif.";
    } else {
        // Handle file upload
        $target_dir = "images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }

        $image_name = basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check !== false) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $sql = "INSERT INTO products (name, description, price, image, rating, sold, location) VALUES ('$name', '$description', $price, '$image_name', $rating, $sold, '$location')";
                if ($conn->query($sql) === TRUE) {
                    $success = "Produk berhasil ditambahkan!";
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

// Handle delete product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM products WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $success = "Produk berhasil dihapus!";
    } else {
        $error = "Gagal menghapus produk.";
    }
}

// Handle delete user
if (isset($_GET['delete_user'])) {
    $id = $_GET['delete_user'];
    $sql = "DELETE FROM users WHERE id = $id AND role != 'admin'";
    if ($conn->query($sql) === TRUE) {
        $success = "Pengguna berhasil dihapus!";
    } else {
        $error = "Gagal menghapus pengguna.";
    }
}

// Handle edit product
$edit_product = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $sql = "SELECT * FROM products WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $edit_product = $result->fetch_assoc();
    }
}

// Handle update product
if (isset($_POST['update_product'])) {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $rating = floatval($_POST['rating']);
    $sold = intval($_POST['sold']);
    $location = $conn->real_escape_string($_POST['location']);

    // Fetch current product for image if not in edit mode
    $current_image = '';
    $sql_fetch = "SELECT image FROM products WHERE id = $id";
    $result_fetch = $conn->query($sql_fetch);
    if ($result_fetch && $result_fetch->num_rows > 0) {
        $current_product = $result_fetch->fetch_assoc();
        $current_image = $current_product['image'];
    } else {
        $error = "Produk tidak ditemukan.";
    }

    if ($price <= 0) {
        $error = "Harga harus lebih besar dari 0.";
    } elseif ($rating < 0 || $rating > 5) {
        $error = "Rating harus antara 0 dan 5.";
    } elseif ($sold < 0) {
        $error = "Jumlah terjual harus positif.";
    } else {
        $image_name = $current_image; // Default to existing image
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $target_dir = "images/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $image_name = basename($_FILES["image"]["name"]);
            $target_file = $target_dir . $image_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["image"]["tmp_name"]);
            if ($check !== false && in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    // Success, new image uploaded
                } else {
                    $error = "Gagal mengupload gambar.";
                }
            } else {
                $error = "File yang dipilih bukan gambar valid.";
            }
        }

        if (!isset($error)) {
            $sql = "UPDATE products SET name='$name', description='$description', price=$price, image='$image_name', rating=$rating, sold=$sold, location='$location' WHERE id=$id";
            if ($conn->query($sql) === TRUE) {
                $success = "Produk berhasil diperbarui!";
                $edit_product = null; // Reset edit mode
            } else {
                $error = "Gagal memperbarui produk: " . $conn->error;
            }
        }
    }
}
// Fetch products
$sql = "SELECT * FROM products";
$products = $conn->query($sql);
if (!$products) {
    die("Error fetching products: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin - TokoKu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <a href="home.html" class="logo"><i class="fas fa-shopping-bag"></i> TokoKu</a>
    <nav>
      <a href="home.html"><i class="fas fa-home"></i> Beranda</a>
      <a href="index.php"><i class="fas fa-box"></i> Produk</a>
      <a href="admin.php"><i class="fas fa-cog"></i> Admin</a>
      <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?= $_SESSION['user']['username'] ?>)</a>
    </nav>
  </header>

  <main>
    <h2>Selamat datang, Admin <?= $_SESSION['user']['username'] ?> 👋</h2>

    <?php if (isset($success)): ?>
      <p class="success"><?= $success ?></p>
    <?php endif; ?>
    <?php if (isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <h3><?php echo $edit_product ? 'Edit Produk' : 'Tambah Produk Baru'; ?></h3>
    <form method="post" enctype="multipart/form-data" class="checkout-form">
      <?php if ($edit_product): ?>
        <input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>">
      <?php endif; ?>
      <label>Nama Produk:</label>
      <input type="text" name="name" value="<?php echo $edit_product ? $edit_product['name'] : ''; ?>" required>

      <label>Deskripsi:</label>
      <textarea name="description" required><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>

      <label>Harga:</label>
      <input type="number" name="price" step="0.01" value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>" required>

      <label>Gambar Produk:</label>
      <?php if ($edit_product && $edit_product['image']): ?>
        <img src="images/<?php echo $edit_product['image']; ?>" alt="Current Image" style="max-width: 100px; margin-bottom: 10px;">
      <?php endif; ?>
      <input type="file" name="image" accept="image/*" <?php echo $edit_product ? '' : 'required'; ?>>

      <label>Rating:</label>
      <input type="number" name="rating" step="0.1" min="0" max="5" value="<?php echo $edit_product ? $edit_product['rating'] : '4.5'; ?>" required>

      <label>Jumlah Terjual:</label>
      <input type="number" name="sold" min="0" value="<?php echo $edit_product ? $edit_product['sold'] : '120'; ?>" required>

      <label>Lokasi:</label>
      <input type="text" name="location" value="<?php echo $edit_product ? $edit_product['location'] : 'Jakarta'; ?>" required>

      <button type="submit" name="<?php echo $edit_product ? 'update_product' : 'add_product'; ?>"><?php echo $edit_product ? 'Perbarui Produk' : 'Tambah Produk'; ?></button>
      <?php if ($edit_product): ?>
        <a href="admin.php" class="btn-secondary">Batal Edit</a>
      <?php endif; ?>
    </form>

    <h3>Daftar Produk</h3>
    <table class="tabel-cart">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $products->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
            <td>
              <a href="admin.php?edit=<?= $row['id'] ?>" style="color: #0073e6; margin-right: 10px;">Edit</a>
              <a href="admin.php?delete=<?= $row['id'] ?>" class="hapus" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <h3>Kelola Pengguna</h3>
    <?php
    $sql_users = "SELECT id, username, role FROM users";
    $users = $conn->query($sql_users);
    if ($users->num_rows > 0): ?>
      <table class="tabel-cart">
        <thead>
          <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
              <td><?= $user['id'] ?></td>
              <td><?= $user['username'] ?></td>
              <td><?= $user['role'] ?></td>
              <td>
                <?php if ($user['role'] !== 'admin'): ?>
                  <a href="admin.php?delete_user=<?= $user['id'] ?>" class="hapus" onclick="return confirm('Yakin hapus pengguna ini?')">Hapus</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>Tidak ada pengguna.</p>
    <?php endif; ?>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
