<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kasus WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $klien = $_POST['klien'];
    $tanggal = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $status = $_POST['status'];
    $deskripsi = $_POST['deskripsi'];

    $update = mysqli_query($conn, "UPDATE kasus SET klien='$klien', tanggal='$tanggal', jenis='$jenis', status='$status', deskripsi='$deskripsi' WHERE id='$id'");

    if ($update) {
        header("Location: dashboard.php?pesan=update_sukses");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Kasus - LexCorp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { background-color: #0b0d17; }
        .header-box { background-color: #0b0d17; color: white; padding: 30px 0; border-bottom: 5px solid #d4af37; }
        .btn-update { background-color: #0b0d17; color: white; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">⚖ FIRM</a>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm">← Kembali</a>
    </div>
</nav>

<div class="header-box text-center">
    <h2>📝 Edit Data Kasus</h2>
    <p class="text-secondary">Perbarui informasi kasus yang telah terdaftar di sistem.</p>
</div>

<div class="container mt-n4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4" style="margin-top: -20px;">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Klien</label>
                            <input type="text" name="klien" class="form-control" value="<?= $data['nama_klien'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Masuk</label>
                            <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal_masuk'] ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Jenis Kasus</label>
                            <select name="jenis_kasus" class="form-select" required>
                                <option value="Pidana" <?= ($data['jenis_kasus'] == 'Pidana') ? 'selected' : '' ?>>Pidana</option>
                                <option value="Perdata" <?= ($data['jenis_kasus'] == 'Perdata') ? 'selected' : '' ?>>Perdata</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Status Kasus</label>
                            <select name="status" class="form-select" required>
                                <option value="Aktif" <?= ($data['status'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                                <option value="Selesai" <?= ($data['status'] == 'Selesai') ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi Kasus</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?= $data['deskripsi'] ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" name="update" class="btn btn-update w-100 fw-bold">Simpan Perubahan</button>
                        <a href="dashboard.php" class="btn btn-light w-50">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>