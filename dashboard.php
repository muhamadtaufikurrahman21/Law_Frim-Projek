<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
$nama_user = $_SESSION['nama'];

// Ambil data kasus milik user yang sedang login
$query = mysqli_query($conn, "SELECT * FROM kasus WHERE id_user = '$id_user'");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Firm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-dark { background-color: #0b0d17 !important; }
        .hero-section { 
            background-color: #0b0d17; 
            color: white; 
            padding: 40px 0; 
            border-bottom: 5px solid #d4af37;   
        }
        .card-custom { border-radius: 0; border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn-gold { background-color: #d4af37; color: black; border: none; }
        .btn-gold:hover { background-color: #b8962e; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚖ FIRM</a>
        <div class="ms-auto text-white small">
            Halo, <?= $nama_user; ?> | <a href="logout.php" class="btn btn-sm btn-outline-danger ms-2">Logout</a>
        </div>
    </div>
</nav>

<div class="hero-section">
    <div class="container">
        <h1>Selamat Datang, <?= $nama_user; ?> 👋</h1>
        <p class="text-secondary">Berikut adalah daftar kasus yang sedang anda tangani. Kelola dan pantau status setiap kasus dengan mudah.</p>
    </div>
</div>

<div class="container mt-4">
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Kasus baru berhasil ditambahkan!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="card-title m-0">📁 Data Kasus Saya</h5>
                <a href="tambah_data.php" class="btn btn-gold btn-sm">+ Tambah Kasus</a>
            </div>

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>NAMA KLIEN</th>
                        <th>JENIS KASUS</th>
                        <th>TANGGAL MASUK</th>
                        <th>STATUS</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)): 
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><strong><?= $row['nama_klien']; ?></strong></td> 
                        <td><?= $row['jenis_kasus']; ?></td> 
                        <td><?= date('d/m/Y', strtotime($row['tanggal_masuk'])); ?></td> 

                            <span class="badge bg-success">Aktif</span>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    
                    <?php if(mysqli_num_rows($query) == 0): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada data kasus ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="text-center mt-5 py-3 text-muted small">
    Copyright © 2026 - <span class="fw-bold">Firm</span>. All rights reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>