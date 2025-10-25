<?php include "header.php"; ?>

<main class="form-page">
  <h2>Login Member</h2>
  <form action="proses-login-member.php" method="POST">
    <label>Username:</label>
    <input type="text" name="username" required>

    <label>Password:</label>
    <input type="password" name="password" required>

    <button type="submit">Login</button>
  </form>
</main>

<?php include "footer.php"; ?>