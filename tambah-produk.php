<?php include "header.php"; ?>

<main class="admin-page">
  <section>
    <h2>Tambah Produk</h2>
    <form method="POST" action="proses-tambah-produk.php" enctype="multipart/form-data">
      <label>Nama Produk:</label>
      <input type="text" name="nama" required><br>

      <label>Harga:</label>
      <input type="number" name="harga" required><br>

      <label>Stok:</label>
      <input type="number" name="stok" required><br>

      <label>Gambar Produk:</label>
      <input type="file" name="gambar"><br><br>

      <button type="submit">Simpan</button>
    </form>
  </section>
</main>

<?php include "footer.php"; ?>