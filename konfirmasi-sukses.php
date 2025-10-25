<?php 
include "header.php"; 

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$username = $_GET['username'] ?? '';
$password = $_GET['password'] ?? '';

?>

<main class="admin-page">
  <section>
    <h2>Konfirmasi Member Berhasil</h2>
    <p>Member telah berhasil dikonfirmasi dan akun telah dibuat.</p>
    <p><strong>Harap catat dan berikan informasi berikut kepada member:</strong></p>
    <ul>
      <li><strong>Username:</strong> <?= htmlspecialchars($username) ?></li>
      <li><strong>Password:</strong> <?= htmlspecialchars($password) ?></li>
    </ul>
    <a href="admin.php" class="btn">Kembali ke Panel Admin</a>
  </section>
</main>

<?php include "footer.php"; ?>