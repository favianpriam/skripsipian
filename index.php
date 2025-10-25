<?php require_once 'koneksi.php'; ?>
<?php include "header.php"; ?>
<?php include "data-produk.php"; ?>

<main>
  <section class="hero">
    <h1>Selamat Datang di PBG GYM</h1>
    <p>Buka setiap hari pukul <strong>07:00 - 22:00</strong></p>
    <p><i>Kecuali hari libur nasional (tutup)</i></p>
  </section>

  <section class="produk">
    <h2>Ketersediaan Produk</h2>
    <div class="produk-grid">
      <?php foreach($produk as $p): ?>
        <div class="card">
          <!-- tampilkan gambar produk -->
          <?php if(!empty($p["gambar"])): ?>
            <img src="<?= $p["gambar"]; ?>" alt="<?= $p["nama"]; ?>" style="max-width:150px; display:block; margin-bottom:10px; margin-left: auto; margin-right: auto;">
          <?php else: ?>
            <img src="uploads/no-image.png" alt="No Image" style="max-width:150px; display:block; margin-bottom:10px; margin-left: auto; margin-right: auto;">
          <?php endif; ?>

          <h3><?= $p["nama"]; ?></h3>
          <p>Harga: Rp <?= number_format($p["harga"],0,',','.') ?></p>
          <p>Status: 
            <?php if ($p['stok'] > 0): ?>
              <span class="badge badge-tersedia">Tersedia</span>
            <?php else: ?>
              <span class="badge badge-habis">Habis</span>
            <?php endif; ?>
          </p>
          <p>Stok: <?= $p['stok']; ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>

<?php include "footer.php"; ?>
