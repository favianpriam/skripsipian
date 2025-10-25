<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $hp = $_POST['hp'];
    $paket = $_POST['paket'];

    $sql = "INSERT INTO pending_member (nama, username, email, hp, paket) VALUES (?, ?, ?, ?, ?)";

    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $username, $email, $hp, $paket);

        if (mysqli_stmt_execute($stmt)) {
            // Redirect to a success page or show a message
            header("Location: daftar.php?status=pending");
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
    header("Location: daftar.php");
    exit();
}
?>