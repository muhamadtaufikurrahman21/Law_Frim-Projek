<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id_user = $_SESSION['id_user'];
    // PERBAIKAN 1: Pastikan variabel ini ada jika memang digunakan di form
    $nomor_kasus = isset($_POST['nomor_kasus']) ? $_POST['nomor_kasus'] : ''; 
    $klien = $_POST['klien'];
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $status = $_POST['status'];
    $deskripsi = $_POST['deskripsi'];

    // PERBAIKAN 2: Sesuaikan nama kolom (klien) dengan yang ada di database kamu.
    // Jika di database namanya 'nama_klien', ubah teks 'klien' di bawah menjadi 'nama_klien'.
    $query = mysqli_query($conn, "INSERT INTO kasus (id_user, nama_klien, jenis_kasus, tanggal_masuk, status, deskripsi, nomor_kasus) 
     VALUES ('$id_user', '$nomor_klien', '$jenis_kasus', '$tanggal_masuk', '$status', '$deskripsi', '$nomor_kasus')");

    if ($query) {
        header("Location: dashboard.php?pesan=sukses");
    } else {
        // Tambahkan ini untuk melihat error jika query gagal
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Kasus - LawFirm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #0b0d17; }
        .header-box { background-color: #0b0d17; color: white; padding: 30px 0; border-bottom: 5px solid #d4af37; }
        .btn-gold { background-color: #d4af37; color: black; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚖ FIRM</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">← Dashboard</a>
    </div>
</nav>

<div class="header-box text-center">
    <h2>Input Data Kasus</h2>
    <p class="text-secondary">Silakan isi formulir berikut untuk mendaftarkan kasus baru.</p>
</div>

<div class="container mt-n4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4" style="margin-top: -20px;">
                <form method="POST">
                    <div class="row">
                        <!-- PERBAIKAN 3: Tambahkan input nomor_kasus agar tidak 'Undefined index' -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nomor Kasus *</label>
                            <input type="text" name="nomor_kasus" class="form-control" placeholder="Contoh: KS-2026-001" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk *</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Klien *</label>
                        <input type="text" name="klien" class="form-control" placeholder="Nama lengkap klien" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis Kasus *</label>
                            <select name="jenis" class="form-select" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="Pidana">Pidana</option>
                                <option value="Perdata">Perdata</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status Kasus *</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Kasus *</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Uraikan kasus secara singkat..."></textarea>
                    </div>
                    <button type="submit" name="simpan" class="btn btn-gold w-100 fw-bold">Simpan Kasus</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>