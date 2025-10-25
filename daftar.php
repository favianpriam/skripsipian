<?php include "header.php"; ?>

<main class="form-page">
  <?php if (isset($_GET['status']) && $_GET['status'] == 'pending'): ?>
    <h2>Pendaftaran Berhasil</h2>
    <p>Terima kasih telah mendaftar. Pendaftaran Anda sedang kami proses.</p>
    <p>Silakan tunggu konfirmasi dari admin kami melalui email atau WhatsApp.</p>
    <a href="index.php" class="btn">Kembali ke Halaman Utama</a>
  <?php else: ?>
    <h2>Daftar Member Baru</h2>
    <form action="proses-daftar.php" method="POST">
      <label>Nama Lengkap:</label>
      <input type="text" name="nama" required>

      <label>Username:</label>
      <input type="text" name="username" required>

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

      <button type="submit">Daftar</button>
    </form>
  <?php endif; ?>
</main>

<?php include "footer.php"; ?>