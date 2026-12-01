<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
$res = mysqli_query($conn, "
    SELECT courses.*, categories.name AS category_name, users.name AS author_name
    FROM courses
    JOIN categories ON courses.category_id = categories.id
    JOIN users ON courses.author_id = users.id
    WHERE courses.id = $id
");
$course = mysqli_fetch_assoc($res);

if (!$course) {
    die("Kelas tidak ditemukan. <a href='catalog.php'>Kembali ke katalog</a>");
}

$user_id = $_SESSION['user_id'] ?? 0;
$sudah_enroll = false;

if ($user_id > 0) {
    $cek = mysqli_query($conn, "SELECT id FROM enrollments WHERE user_id=$user_id AND course_id=$id");
    $sudah_enroll = mysqli_num_rows($cek) > 0;
}

// Proses Enroll Gratis
if (isset($_POST['enroll'])) {
    if ($user_id == 0) {
        header("Location: login.php");
        exit;
    }
    if (!$sudah_enroll && $course['status'] == 'published') {
        mysqli_query($conn, "INSERT IGNORE INTO enrollments (user_id, course_id) VALUES ($user_id, $id)");
    }
    header("Location: learn.php?course_id=$id");
    exit;
}

$materials = mysqli_query($conn, "SELECT * FROM materials WHERE course_id=$id ORDER BY sort_order ASC");
$quizzes = mysqli_query($conn, "SELECT * FROM quizzes WHERE course_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($course['title']) ?> - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <div class="card">
        <span class="badge"><?= htmlspecialchars($course['category_name']) ?></span>
        <span class="badge"><?= htmlspecialchars($course['level']) ?></span>
        <span class="badge badge-free">Gratis</span>

        <h1 style="margin:10px 0; color:#1e1b4b;"><?= htmlspecialchars($course['title']) ?></h1>
        <p style="color:#555; margin-bottom:10px;">Kontributor: <strong><?= htmlspecialchars($course['author_name']) ?></strong></p>
        <p style="margin-bottom:20px;"><?= nl2br(htmlspecialchars($course['description'])) ?></p>

        <?php if ($sudah_enroll): ?>
            <a href="learn.php?course_id=<?= $id ?>" class="btn">Lanjut Belajar →</a>
        <?php elseif ($user_id > 0): ?>
            <form method="POST">
                <button type="submit" name="enroll" class="btn">Enroll Gratis Sekarang</button>
            </form>
        <?php else: ?>
            <a href="login.php" class="btn">Login untuk Enroll Gratis</a>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 style="margin-bottom:10px;">Daftar Materi</h3>
        <?php if (mysqli_num_rows($materials) == 0): ?>
            <p style="color:#666;">Belum ada materi.</p>
        <?php else: ?>
            <ul style="padding-left:20px;">
                <?php while ($m = mysqli_fetch_assoc($materials)): ?>
                    <li style="margin-bottom:6px;"><?= htmlspecialchars($m['title']) ?> (<?= strtoupper($m['type']) ?>)</li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 style="margin-bottom:10px;">Kuis Evaluasi</h3>
        <?php if (mysqli_num_rows($quizzes) == 0): ?>
            <p style="color:#666;">Belum ada kuis.</p>
        <?php else: ?>
            <ul style="padding-left:20px;">
                <?php while ($qz = mysqli_fetch_assoc($quizzes)): ?>
                    <li><?= htmlspecialchars($qz['title']) ?></li>
                <?php endwhile; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<div class="footer">EduSpace — Learn, Share, and Grow Together (SDG 4)</div>
</body>
</html>
