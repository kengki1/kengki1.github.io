<?php
session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user']['id'];
$user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc();

if (isset($_POST['update'])) {
    $address = $conn->real_escape_string($_POST['address']);

    // Handle file uploads
    $profile_photo = $user['profile_photo'] ?? '';
    $id_card = $user['id_card'] ?? '';

    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
        $profile_photo = 'uploads/' . basename($_FILES['profile_photo']['name']);
        move_uploaded_file($_FILES['profile_photo']['tmp_name'], $profile_photo);
    }

    if (isset($_FILES['id_card']) && $_FILES['id_card']['error'] == 0) {
        $id_card = 'uploads/' . basename($_FILES['id_card']['name']);
        move_uploaded_file($_FILES['id_card']['tmp_name'], $id_card);
    }

    $sql = "UPDATE users SET address='$address', profile_photo='$profile_photo', id_card='$id_card' WHERE id=$user_id";
    if ($conn->query($sql) === TRUE) {
        $success = "Profil berhasil diperbarui!";
        $user = $conn->query("SELECT * FROM users WHERE id=$user_id")->fetch_assoc(); // Refresh data
    } else {
        $error = "Gagal memperbarui profil!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - TokoKu</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <div class="checkout-form">
      <h2><i class="fas fa-user"></i> Profil Pengguna</h2>
      <?php if (!empty($success)) echo "<p class='success'>$success</p>"; ?>
      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
      <form method="post" enctype="multipart/form-data">
        <label for="username"><i class="fas fa-user"></i> Username</label>
        <input type="text" id="username" value="<?= $user['username'] ?>" disabled>

        <label for="address"><i class="fas fa-map-marker-alt"></i> Alamat</label>
        <textarea id="address" name="address" rows="3" required><?= $user['address'] ?></textarea>

        <label for="profile_photo"><i class="fas fa-camera"></i> Foto Profil</label>
        <?php if (!empty($user['profile_photo'])): ?>
          <img src="<?= $user['profile_photo'] ?>" alt="Foto Profil" style="max-width: 100px; margin-bottom: 10px;">
        <?php endif; ?>
        <input type="file" id="profile_photo" name="profile_photo" accept="image/*">

        <label for="id_card"><i class="fas fa-id-card"></i> Kartu Identitas</label>
        <?php if (!empty($user['id_card'])): ?>
          <img src="<?= $user['id_card'] ?>" alt="Kartu Identitas" style="max-width: 100px; margin-bottom: 10px;">
        <?php endif; ?>
        <input type="file" id="id_card" name="id_card" accept="image/*">

        <button type="submit" name="update"><i class="fas fa-save"></i> Perbarui Profil</button>
      </form>
    </div>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
