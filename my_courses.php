<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION['user_id'];

$enrollments = mysqli_query($conn, "
    SELECT enrollments.id AS enrollment_id, courses.*, categories.name AS category_name
    FROM enrollments
    JOIN courses ON enrollments.course_id = courses.id
    JOIN categories ON courses.category_id = categories.id
    WHERE enrollments.user_id = $uid
    ORDER BY enrollments.enrolled_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Courses - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <h1 style="margin-bottom:16px;">My Courses</h1>

    <?php if (mysqli_num_rows($enrollments) == 0): ?>
        <div class="card">Kamu belum enroll kelas apa pun. <a href="catalog.php" style="color:#4f46e5;">Buka Katalog</a></div>
    <?php else: ?>
        <div class="grid-3">
            <?php while ($c = mysqli_fetch_assoc($enrollments)):
                $cid = (int)$c['id'];
                $eid = (int)$c['enrollment_id'];
                $tot = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM materials WHERE course_id=$cid"))['c'];
                $done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM learning_progress WHERE enrollment_id=$eid"))['c'];
                $persen = $tot > 0 ? round(($done / $tot) * 100) : 0;
            ?>
            <div class="course-card">
                <div class="course-banner"><?= htmlspecialchars($c['category_name']) ?></div>
                <div class="course-body">
                    <h3><?= htmlspecialchars($c['title']) ?></h3>
                    <p>Progres: <strong><?= $persen ?>%</strong> (<?= $done ?>/<?= $tot ?> materi)</p>
                    <div class="progress-bg"><div class="progress-fill" style="width:<?= $persen ?>%"></div></div>
                    <div class="course-footer" style="margin-top:12px;">
                        <a href="discussion.php?course_id=<?= $cid ?>" style="color:#555;">Diskusi</a>
                        <a href="learn.php?course_id=<?= $cid ?>" class="btn">Lanjut Belajar</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
