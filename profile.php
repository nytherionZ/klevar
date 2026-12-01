<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$msg = "";

if (isset($_POST['simpan'])) {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $pass = $_POST['password'];
    if ($pass != '') {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET name='$name', password_hash='$hash' WHERE id=$uid");
    } else {
        mysqli_query($conn, "UPDATE users SET name='$name' WHERE id=$uid");
    }
    $_SESSION['name'] = $_POST['name'];
    $msg = "Profil berhasil diperbarui!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profile - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container auth-box">
    <div class="card">
        <h2 style="margin-bottom:12px;">Profil Saya</h2>
        <?php if ($msg): ?><div class="alert alert-ok"><?= $msg ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="text" class="input" value="<?= htmlspecialchars($_SESSION['email']) ?>" disabled>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="name" class="input" value="<?= htmlspecialchars($_SESSION['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Password Baru (opsional)</label>
                <input type="password" name="password" class="input" placeholder="Kosongkan jika tidak diubah">
            </div>
            <button type="submit" name="simpan" class="btn">Simpan</button>
        </form>
    </div>
</div>
</body>
</html>
