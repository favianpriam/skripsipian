<?php
require_once 'koneksi.php';
$sql = "SELECT id, nama, harga, stok, gambar FROM produk";
$result = mysqli_query($koneksi, $sql);

$produk = [];
if (mysqli_num_rows($result) > 0) {
  while($row = mysqli_fetch_assoc($result)) {
    $produk[] = $row;
  }
}
?>
