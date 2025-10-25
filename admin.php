<?php 
include "header.php"; 
if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "data-member.php";
include "data-produk.php";

// Fetch pending members
$sql_pending = "SELECT * FROM pending_member ORDER BY tanggal_daftar ASC";
$result_pending = mysqli_query($koneksi, $sql_pending);
$pending_member = [];
if (mysqli_num_rows($result_pending) > 0) {
  while($row = mysqli_fetch_assoc($result_pending)) {
    $pending_member[] = $row;
  }
}
?>

<main class="admin-page">
  <h2>Dashboard Admin</h2>

  <section>
    <h3>Pendaftar Menunggu Konfirmasi</h3>
    <table border="1" cellpadding="10">
      <tr><th>ID</th><th>Nama</th><th>Username</th><th>Email</th><th>No HP</th><th>Paket</th><th>Tanggal Daftar</th><th>Aksi</th></tr>
      <?php foreach($pending_member as $pm): ?>
      <tr>
        <td><?= $pm["id"] ?></td>
        <td><?= $pm["nama"] ?></td>
        <td><?= $pm["username"] ?></td>
        <td><?= $pm["email"] ?></td>
        <td><?= $pm["hp"] ?></td>
        <td><?= $pm["paket"] ?></td>
        <td><?= $pm["tanggal_daftar"] ?></td>
        <td>
          <a href="konfirmasi-member.php?id=<?= $pm["id"] ?>" class="btn btn-tambah">Konfirmasi</a>
          <a href="tolak-member.php?id=<?= $pm["id"] ?>" class="btn btn-hapus">Tolak</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  </section>

<section>
  <h3>Daftar Member</h3>
  <a href="tambah-member.php" class="btn btn-tambah">Tambah Member</a>
  <table border="1" cellpadding="10">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Username</th>
      <th>Password</th>
      <th>Email</th>
      <th>No HP</th>
      <th>Paket</th>
      <th>Masa Aktif</th>
      <th>Riwayat Perpanjang</th>
      <th>Aksi</th>
    </tr>
    <?php foreach($member as $m): ?>
      <?php
        // Hitung riwayat perpanjangan dari membership_extensions
        $id_member = $m["id"];
        $q = mysqli_query($koneksi, "SELECT COUNT(*) as total 
                                     FROM membership_extensions 
                                     WHERE member_id='$id_member' 
                                     AND confirmed_by <> 'pending'");
        $riwayat = mysqli_fetch_assoc($q);
        $total_perpanjang = $riwayat['total'];

        // Tampilkan expired_date
        $expired = isset($m["expired_date"]) ? $m["expired_date"] : "-";
      ?>
      <tr>
        <td><?= $m["id"] ?></td>
        <td><?= $m["nama"] ?></td>
        <td><?= $m["username"] ?></td>
        <td><?= $m["password"] ?></td>
        <td><?= $m["email"] ?></td>
        <td><?= $m["hp"] ?></td>
        <td><?= $m["paket"] ?></td>
        <td><?= $expired ?></td>
        <td><?= $total_perpanjang ?> kali</td>
        <td>
          <a href="edit-member.php?id=<?= $m["id"] ?>" class="btn btn-edit">Edit</a>
          <a href="hapus-member.php?id=<?= $m["id"] ?>" class="btn btn-hapus">Hapus</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</section>


  <section>
  <h3>Katalog Produk</h3>
  <a href="tambah-produk.php" class="btn btn-tambah">Tambah Produk</a>
  <table border="1" cellpadding="10">
    <tr>
      <th>Nama</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Gambar</th>
      <th>Aksi</th>
    </tr>
    <?php foreach($produk as $p): ?>
    <tr>
      <td><?= $p["nama"] ?></td>
      <td><?= $p["harga"] ?></td>
      <td>
        <?php if ($p['stok'] > 0): ?>
          <span class="badge badge-tersedia">Tersedia (<?= $p['stok'] ?>)</span>
        <?php else: ?>
          <span class="badge badge-habis">Habis</span>
        <?php endif; ?>
      </td>
      <td>
        <?php if (!empty($p['gambar'])): ?>
          <img src="<?= $p['gambar'] ?>" width="80">
        <?php else: ?>
          <span style="color: gray;">(Belum ada)</span>
        <?php endif; ?>
      </td>
      <td>
        <a href="edit-produk.php?id=<?= $p["id"] ?>" class="btn btn-edit">Edit</a>
        <a href="hapus-produk.php?id=<?= $p["id"] ?>" class="btn btn-hapus" onclick="return confirm('Anda yakin ingin menghapus produk ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
</section>
<!--
<section>
  <h3>Log Aktivitas</h3>
  <div style="max-height:300px; overflow-y:auto; border:1px solid #ccc; padding:10px; background:#f9f9f9;">
    <table border="1" cellpadding="8" width="100%">
      <tr><th>Waktu</th><th>Aksi</th><th>Keterangan</th></tr>
      <?php
      $qlog = mysqli_query($koneksi, "SELECT * FROM log_aktivitas ORDER BY waktu DESC LIMIT 20");
      while($log = mysqli_fetch_assoc($qlog)):
      ?>
        <tr>
          <td><?= $log['waktu'] ?></td>
          <td><?= $log['aksi'] ?></td>
          <td><?= $log['keterangan'] ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</section>
-->

</main>

<?php include "footer.php"; ?>
