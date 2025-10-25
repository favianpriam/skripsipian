<?php 
include "header.php"; 
if (isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit;
}
?>

<main class="login-page">
  <div class="login-box">
    <h2>Login Admin</h2>
    <form action="proses-login.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</main>

<?php include "footer.php"; ?>
