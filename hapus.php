<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

// Ambil ID dari URL
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = mysqli_query($conn, "DELETE FROM kasus WHERE id = '$id'");

    if ($query) {
        header("Location: dashboard.php?pesan=hapus_sukses");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    header("Location: dashboard.php");
}
?>