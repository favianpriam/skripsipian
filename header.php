<?php if (session_status() == PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PBG GYM</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <nav class="navbar">
    <div class="logo">PBG GYM</div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="daftar.php">Daftar Member Baru</a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if (isset($_SESSION['admin'])): ?>
        <li><a href="perpanjang.php">Perpanjang Member</a></li>
        <li><a href="admin.php">Admin</a></li>
        <li><a href="logout.php" class="btn">Logout Admin</a></li>
      <?php elseif (isset($_SESSION['member'])): ?>
        <li><a href="perpanjang.php">Perpanjang Member</a></li>
        <li><a href="logout-member.php" class="btn">Logout</a></li>
      <?php else: ?>
        <li><a href="login-member.php">Login Member</a></li>
        <li><a href="login.php" class="btn">Login Admin</a></li>
      <?php endif; ?>
    </ul>
  </nav>
</header>