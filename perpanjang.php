<?php include "header.php"; ?>

<main class="form-page">
  <h2>Perpanjang Member</h2>
  <form action="proses-perpanjang.php" method="POST">
    <label>ID Member:</label>
    <input type="text" name="id_member" required>

    <label>Paket Perpanjangan:</label>
    <select name="paket">
      <option value="Bulanan">Bulanan</option>
      <option value="3 Bulan">3 Bulan</option>
      <option value="Tahunan">Tahunan</option>
    </select>

    <button type="submit">Perpanjang</button>
  </form>
</main>

<?php include "footer.php"; ?>
