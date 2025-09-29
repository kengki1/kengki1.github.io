<?php
session_start();
include "config.php";

if (isset($_POST['register'])) {
  $username = $conn->real_escape_string($_POST['username']);
  $password = md5($_POST['password']);
  $role = $conn->real_escape_string($_POST['role']);
  $address = $conn->real_escape_string($_POST['address']);

  // Handle file uploads
  $profile_photo = '';
  $id_card = '';

  if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] == 0) {
    $profile_photo = 'uploads/' . basename($_FILES['profile_photo']['name']);
    move_uploaded_file($_FILES['profile_photo']['tmp_name'], $profile_photo);
  }

  if (isset($_FILES['id_card']) && $_FILES['id_card']['error'] == 0) {
    $id_card = 'uploads/' . basename($_FILES['id_card']['name']);
    move_uploaded_file($_FILES['id_card']['tmp_name'], $id_card);
  }

  // cek username
  $cek = $conn->query("SELECT * FROM users WHERE username='$username'");
  if ($cek->num_rows > 0) {
      $error = "❌ Username sudah dipakai!";
  } else {
      $sql = "INSERT INTO users (username, password, role, address, profile_photo, id_card) VALUES ('$username', '$password', '$role', '$address', '$profile_photo', '$id_card')";
      if ($conn->query($sql) === TRUE) {
          $_SESSION['success'] = "✅ Akun berhasil dibuat, silakan login.";
          header("Location: login.html");
          exit;
      } else {
          $error = "Gagal daftar akun!";
      }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - TokoKu</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <header>
    <a href="home.html" class="logo"><i class="fas fa-shopping-bag"></i> TokoKu</a>
    <nav>
      <a href="home.html"><i class="fas fa-home"></i> Beranda</a>
      <a href="index.php"><i class="fas fa-box"></i> Produk</a>
      <a href="login.html"><i class="fas fa-sign-in-alt"></i> Login</a>
      <a href="register.php"><i class="fas fa-user-plus"></i> Daftar</a>
    </nav>
  </header>

  <main>
    <div class="login-box">
      <h2><i class="fas fa-user-plus"></i> Daftar Akun Baru</h2>
      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
      <form method="post" enctype="multipart/form-data">
        <label for="username"><i class="fas fa-user"></i> Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password"><i class="fas fa-lock"></i> Password</label>
        <input type="password" id="password" name="password" required>

        <label for="address"><i class="fas fa-map-marker-alt"></i> Alamat</label>
        <textarea id="address" name="address" rows="3" required></textarea>

        <label for="profile_photo"><i class="fas fa-camera"></i> Foto Profil</label>
        <input type="file" id="profile_photo" name="profile_photo" accept="image/*">

        <label for="id_card"><i class="fas fa-id-card"></i> Kartu Identitas</label>
        <input type="file" id="id_card" name="id_card" accept="image/*">

        <label for="role"><i class="fas fa-user-tag"></i> Daftar sebagai:</label>
        <div class="role-selection">
          <label class="role-option">
            <input type="radio" name="role" value="pelanggan" required>
            <span class="role-label"><i class="fas fa-shopping-cart"></i> Pelanggan</span>
          </label>
          <label class="role-option">
            <input type="radio" name="role" value="admin">
            <span class="role-label"><i class="fas fa-store"></i> Pemilik Toko</span>
          </label>
        </div>

        <button type="submit" name="register"><i class="fas fa-user-plus"></i> Daftar</button>
      </form>
      <p>Sudah punya akun? <a href="login.html">Login</a></p>
    </div>
  </main>

  <footer>
    <div class="scrolling-text">Selamat datang di TokoKu - Belanja online mudah dan aman - Temukan produk terbaik dengan harga terjangkau - Pengiriman cepat ke seluruh Indonesia</div>
    <p>&copy; 2023 TokoKu. Semua hak dilindungi.</p>
  </footer>
  <script src="script.js"></script>
</body>
</html>
