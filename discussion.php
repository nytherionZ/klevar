<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$course_id = (int)($_GET['course_id'] ?? 0);
$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM courses WHERE id=$course_id"));

if (isset($_POST['kirim'])) {
    $pesan = mysqli_real_escape_string($conn, trim($_POST['message']));
    if ($pesan != '') {
        mysqli_query($conn, "INSERT INTO discussions (course_id, user_id, message) VALUES ($course_id, $uid, '$pesan')");
    }
    header("Location: discussion.php?course_id=$course_id");
    exit;
}

$msgs = mysqli_query($conn, "
    SELECT discussions.*, users.name AS user_name
    FROM discussions
    JOIN users ON discussions.user_id = users.id
    WHERE discussions.course_id = $course_id
    ORDER BY discussions.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Diskusi Kelas - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section" style="max-width:760px;">
    <a href="learn.php?course_id=<?= $course_id ?>" class="btn-outline" style="margin-bottom:14px;">← Kembali ke Materi</a>
    <h2 style="margin-bottom:14px;">Diskusi: <?= htmlspecialchars($course['title']) ?></h2>

    <div class="card">
        <form method="POST">
            <div class="form-group">
                <label>Tulis Pesan</label>
                <textarea name="message" rows="3" class="input" required placeholder="Tanya atau diskusi materi di sini..."></textarea>
            </div>
            <button type="submit" name="kirim" class="btn">Kirim</button>
        </form>
    </div>

    <?php while ($m = mysqli_fetch_assoc($msgs)): ?>
        <div class="card" style="padding:14px;">
            <div style="font-size:13px; color:#555; margin-bottom:6px;">
                <strong><?= htmlspecialchars($m['user_name']) ?></strong> • <?= $m['created_at'] ?>
            </div>
            <p><?= nl2br(htmlspecialchars($m['message'])) ?></p>
        </div>
    <?php endwhile; ?>
</div>
</body>
</html>
