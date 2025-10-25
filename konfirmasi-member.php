<?php
require_once 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Start transaction
    mysqli_begin_transaction($koneksi);

    try {
        // 1. Get the data from pending_member
        $sql_select = "SELECT * FROM pending_member WHERE id = ?";
        $stmt_select = mysqli_prepare($koneksi, $sql_select);
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $pending_member = mysqli_fetch_assoc($result);

        if ($pending_member) {
            // 2. Generate password
            $password = substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // 3. Insert the data into member
            $sql_insert = "INSERT INTO member (nama, email, hp, paket, username, password) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_insert = mysqli_prepare($koneksi, $sql_insert);
            mysqli_stmt_bind_param($stmt_insert, "ssssss", $pending_member['nama'], $pending_member['email'], $pending_member['hp'], $pending_member['paket'], $pending_member['username'], $hashed_password);
            mysqli_stmt_execute($stmt_insert);

            // 4. Delete from pending_member
            $sql_delete = "DELETE FROM pending_member WHERE id = ?";
            $stmt_delete = mysqli_prepare($koneksi, $sql_delete);
            mysqli_stmt_bind_param($stmt_delete, "i", $id);
            mysqli_stmt_execute($stmt_delete);

            // Commit transaction
            mysqli_commit($koneksi);

            // Redirect to a success page to show the generated credentials
            header("Location: konfirmasi-sukses.php?username=" . urlencode($pending_member['username']) . "&password=" . urlencode($password));
            exit();
        } else {
            throw new Exception("Pending member not found.");
        }
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($koneksi);
        echo "Error: " . $e->getMessage();
    }

    mysqli_close($koneksi);
} else {
    header("Location: admin.php");
    exit();
}
?>