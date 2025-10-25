<?php
require_once 'koneksi.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM member WHERE username = ?";

    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $member = mysqli_fetch_assoc($result);

        if ($member && password_verify($password, $member['password'])) {
            // Login successful
            $_SESSION['member'] = [
                'id' => $member['id'],
                'nama' => $member['nama'],
                'username' => $member['username']
            ];
            header("Location: index.php");
            exit();
        } else {
            // Login failed
            header("Location: login-member.php?error=1");
            exit();
        }
    } else {
        echo "ERROR: Could not prepare query: $sql. " . mysqli_error($koneksi);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($koneksi);
} else {
    header("Location: login-member.php");
    exit();
}
?>