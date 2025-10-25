<?php 
include "header.php"; 
include "koneksi.php";

$id = $_GET['id'];
$q = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
?>

<main class="admin-page">
  <section>
    <h2>Edit Produk</h2>
    <form method="POST" action="proses-edit-produk.php" enctype="multipart/form-data">
      <input type="hidden" name="id" value="<?= $data['id'] ?>">
      <label>Nama Produk:</label>
      <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br>

      <label>Harga:</label>
      <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br>

      <label>Stok:</label>
      <input type="number" name="stok" value="<?= $data['stok'] ?>" required><br>

      <label>Gambar Produk:</label><br>
      <?php if($data['gambar']): ?>
        <img src="<?= $data['gambar'] ?>" width="100"><br>
      <?php endif; ?>
      <input type="file" name="gambar"><br><br>

      <button type="submit">Update</button>
    </form>
  </section>
</main>

<?php include "footer.php"; ?>