<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_member = $_POST['id_member'];
    $paket = $_POST['paket'];

    $sql = "UPDATE member SET paket = ? WHERE id = ?";

    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $paket, $id_member);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin.php");
            exit();
        } else {
            echo "ERROR: Could not execute query: $sql. " . mysqli_error($koneksi);
        }
    } else {
        echo "ERROR: Could not prepare query: $sql. " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
} else {
    header("Location: perpanjang.php");
    exit();
}
?>