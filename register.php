<?php
include 'koneksi.php';

$error = "";
$sukses = "";

if (isset($_POST['register'])) {
    $name  = mysqli_real_escape_string($conn, trim($_POST['name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar!";
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "INSERT INTO users (name, email, password_hash, role) VALUES ('$name', '$email', '$hash', 'student')");
        $sukses = "Registrasi berhasil! Silakan <a href='login.php' style='text-decoration:underline;'>login di sini</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container auth-box">
    <div class="card">
        <h2 style="margin-bottom:14px;">Daftar Akun Mahasiswa</h2>
        <?php if ($error): ?><div class="alert alert-err"><?= $error ?></div><?php endif; ?>
        <?php if ($sukses): ?><div class="alert alert-ok"><?= $sukses ?></div><?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="input" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="input" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="input" required minlength="6">
            </div>
            <button type="submit" name="register" class="btn" style="width:100%;">Daftar</button>
        </form>
        <p style="margin-top:14px; font-size:13px; text-align:center;">
            Sudah punya akun? <a href="login.php" style="color:#4f46e5; font-weight:bold;">Login</a>
        </p>
    </div>
</div>
</body>
</html>
