<?php 
session_start();
include 'koneksi.php';

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "" || $password == "") {
        $error = "Semua field wajib diisi";
    } else {
        $query = mysqli_query($conn, "SELECT * FROM user WHERE username='$username' AND password='$password'");
        $data = mysqli_fetch_assoc($query);

        if ($data) {
            $_SESSION['login'] = true;
            $_SESSION['nama'] = $data['nama_lengkap'];
            $_SESSION['id_user'] = $data['id'];
            header("Location: dashboard.php");
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 col-md-4 mx-auto">
        <h3 class="text-center">Login</h3>

        <?php if ($error) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form method="POST">
            <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <button class="btn btn-primary w-100" name="login">Login</button>
        </form>

        <a href="register.php" class="text-center mt-2">Belum punya akun?</a>
    </div>
</div>
</body>
</html>