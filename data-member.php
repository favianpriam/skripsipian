<?php
require_once 'koneksi.php';
$sql = "SELECT id, nama, username, password, email, hp, paket FROM member";
$result = mysqli_query($koneksi, $sql);

$member = [];
if (mysqli_num_rows($result) > 0) {
  while($row = mysqli_fetch_assoc($result)) {
    $member[] = $row;
  }
}
?>
