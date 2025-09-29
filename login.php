<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // samakan dengan register (md5)

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ];

        // arahkan sesuai role
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
            exit;
        } else {
            header("Location: pelanggan.php");
            exit;
        }
    } else {
        $error = "❌ Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <div class="login-box">
      <h2>Form Login</h2>
      <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
      <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>
      </form>
      <p>Belum punya akun? <a href="register.php">Daftar</a></p>
    </div>
  </main>
</body>
</html>
