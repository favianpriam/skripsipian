<?php
include "header.php";
require_once 'koneksi.php';

$id = $_GET['id'];

$sql = "SELECT * FROM member WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "s", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$member = mysqli_fetch_assoc($result);

?>

<main class="form-page">
  <h2>Edit Member</h2>
  <form action="proses-edit-member.php" method="POST">
    <input type="hidden" name="id" value="<?= $member['id'] ?>">
    <label>Nama Lengkap:</label>
    <input type="text" name="nama" value="<?= $member['nama'] ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?= $member['email'] ?>" required>

    <label>No. HP:</label>
    <input type="text" name="hp" value="<?= $member['hp'] ?>" required>

    <label>Paket Membership:</label>
    <select name="paket">
      <option value="Bulanan" <?= ($member['paket'] == 'Bulanan') ? 'selected' : '' ?>>Bulanan</option>
      <option value="3 Bulan" <?= ($member['paket'] == '3 Bulan') ? 'selected' : '' ?>>3 Bulan</option>
      <option value="Tahunan" <?= ($member['paket'] == 'Tahunan') ? 'selected' : '' ?>>Tahunan</option>
    </select>

    <button type="submit">Update</button>
  </form>
</main>

<?php include "footer.php"; ?>
