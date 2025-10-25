<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Get the image path before deleting the record
    $stmt_select = mysqli_prepare($koneksi, "SELECT gambar FROM produk WHERE id = ?");
    if ($stmt_select) {
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $data = mysqli_fetch_assoc($result);
        $gambar = $data['gambar'] ?? null;
        mysqli_stmt_close($stmt_select);
    }

    $sql = "DELETE FROM produk WHERE id = ?";

    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            // Remove the image file
            if (!empty($gambar) && file_exists($gambar)) {
                unlink($gambar);
            }

            // $log = "Hapus produk ID $id";
            // mysqli_query($koneksi, "INSERT INTO log_aktivitas (aksi, keterangan) VALUES ('Hapus Produk', '$log')");
            header("Location: admin.php");
            exit();
        } else {
            echo "ERROR: Could not execute query: $sql. " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "ERROR: Could not prepare query: $sql. " . mysqli_error($koneksi);
    }

    mysqli_close($koneksi);
} else {
    header("Location: admin.php");
    exit();
}
?>