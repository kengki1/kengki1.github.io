<header>
    <a href="home.html" class="logo"><i class="fas fa-shopping-bag"></i> TokoKu</a>
    <nav>
      <a href="home.html"><i class="fas fa-home"></i> Beranda</a>
      <a href="index.php"><i class="fas fa-box"></i> Produk</a>
      <a href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a>
      <?php if (isset($_SESSION['user'])): ?>
        <a href="profile.php"><i class="fas fa-user"></i> Profil</a>
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout (<?= $_SESSION['user']['username'] ?>)</a>
      <?php else: ?>
        <a href="login.html"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="register.php"><i class="fas fa-user-plus"></i> Daftar</a>
      <?php endif; ?>
    </nav>
  </header>
