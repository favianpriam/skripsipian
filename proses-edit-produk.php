<?php
require_once 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Get the current image
    $q = mysqli_query($koneksi, "SELECT gambar FROM produk WHERE id='$id'");
    $data = mysqli_fetch_assoc($q);
    $gambar = $data['gambar'];

    // File upload handling
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $file_ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));

        if (in_array($file_ext, $allowed_types)) {
            if ($_FILES['gambar']['size'] < 5000000) { // 5MB limit
                // Remove old image
                if (!empty($gambar) && file_exists($gambar)) {
                    unlink($gambar);
                }

                $file_name = uniqid('', true) . '.' . $file_ext;
                $target_file = $target_dir . $file_name;

                if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
                    $gambar = $target_file;
                } else {
                    echo "Error uploading file.";
                    exit;
                }
            } else {
                echo "File is too large.";
                exit;
            }
        } else {
            echo "Invalid file type.";
            exit;
        }
    }

    $sql = "UPDATE produk SET nama = ?, harga = ?, stok = ?, gambar = ? WHERE id = ?";

    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssisi", $nama, $harga, $stok, $gambar, $id);

        if (mysqli_stmt_execute($stmt)) {
            // $log = "Edit produk: $nama (stok sekarang $stok)";
            // mysqli_query($koneksi, "INSERT INTO log_aktivitas (aksi, keterangan) VALUES ('Edit Produk', '$log')");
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
    header("Location: data-produk.php");
    exit();
}
?>