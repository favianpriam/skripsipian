<?php include "header.php"; ?>

<main class="form-page">
  <h2>Tambah Member Baru</h2>
  <form action="proses-tambah-member.php" method="POST">
    <label>Nama Lengkap:</label>
    <input type="text" name="nama" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>No. HP:</label>
    <input type="text" name="hp" required>

    <label>Paket Membership:</label>
    <select name="paket">
      <option value="Bulanan">Bulanan</option>
      <option value="3 Bulan">3 Bulan</option>
      <option value="Tahunan">Tahunan</option>
    </select>

    <button type="submit">Tambah</button>
  </form>
</main>

<?php include "footer.php"; ?>
