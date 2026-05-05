<?php
include 'koneksi.php';
$error = "";
$success = "";

if (isset($_POST['register'])) {
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($nama == "" || $username == "" || $password == "") {
        $error = "Semua field wajib diisi!";
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
        
        if (mysqli_num_rows($cek) > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            mysqli_query($conn, "INSERT INTO user VALUES (NULL, '$nama', '$username', '$password')");
            $success = "Registrasi berhasil!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card p-4 col-md-4 mx-auto">
            <h3 class="text-center">Registrasi</h3>

            <?php if ($error) { ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php } ?>

            <?php if ($success) { ?>
                <div class="alert alert-danger"><?= $success ?></div>
            <?php } ?>

            <form method="POST">
                <input type="text" name="nama" class="form-control mb-2" placeholder="Nama Lengkap" required>
                <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
                <button class="btn btn-succes w-100" name="register">Register</button>
            </form>
            
            <a href="login.php" class="text-center mt-2">Sudah punya akun?</a>
        </div>
    </div>
</body>
</html>