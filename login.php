<?php
include 'koneksi.php';

$error = "";
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $pass  = $_POST['password'];

    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['role']    = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container auth-box">
    <div class="card">
        <h2 style="margin-bottom:14px;">Sign In</h2>
        <?php if ($error): ?>
            <div class="alert alert-err"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="input" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="input" required>
            </div>
            <button type="submit" name="login" class="btn" style="width:100%;">Login</button>
        </form>

        <p style="margin-top:14px; font-size:13px; text-align:center;">
            Belum punya akun? <a href="register.php" style="color:#4f46e5; font-weight:bold;">Register</a>
        </p>
        <div class="alert" style="background:#eef2ff; color:#312e81; margin-top:14px; font-size:12px;">
            <strong>Akun Demo:</strong><br>
            Admin: admin@eduspace.id / admin123<br>
            Student: budi@eduspace.id / student123
        </div>
    </div>
</div>
</body>
</html>
