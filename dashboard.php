<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION['user_id'];

$enrollments = mysqli_query($conn, "
    SELECT enrollments.id AS enrollment_id, courses.id AS course_id, courses.title, categories.name AS category_name
    FROM enrollments
    JOIN courses ON enrollments.course_id = courses.id
    JOIN categories ON courses.category_id = categories.id
    WHERE enrollments.user_id = $uid
    ORDER BY enrollments.enrolled_at DESC
");

$quiz_history = mysqli_query($conn, "
    SELECT quiz_results.score, quiz_results.submitted_at, quizzes.title AS quiz_title, courses.title AS course_title
    FROM quiz_results
    JOIN enrollments ON quiz_results.enrollment_id = enrollments.id
    JOIN quizzes ON quiz_results.quiz_id = quizzes.id
    JOIN courses ON quizzes.course_id = courses.id
    WHERE enrollments.user_id = $uid
    ORDER BY quiz_results.submitted_at DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <h1 style="margin-bottom:6px;">Halo, <?= htmlspecialchars($_SESSION['name']) ?></h1>
    <p style="color:#555; margin-bottom:20px;">Ringkasan progres belajar dan nilai kuismu.</p>

    <div class="card">
        <h3 style="margin-bottom:12px;">Kelas yang Diikuti</h3>
        <?php if (mysqli_num_rows($enrollments) == 0): ?>
            <p>Belum mengikuti kelas. <a href="catalog.php" style="color:#4f46e5; font-weight:bold;">Cari kelas di katalog</a>.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Kelas</th>
                    <th>Kategori</th>
                    <th>Progres</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($e = mysqli_fetch_assoc($enrollments)):
                    $cid = (int)$e['course_id'];
                    $eid = (int)$e['enrollment_id'];
                    $tot = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM materials WHERE course_id=$cid"))['c'];
                    $done = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM learning_progress WHERE enrollment_id=$eid"))['c'];
                    $persen = $tot > 0 ? round(($done / $tot) * 100) : 0;
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($e['title']) ?></strong></td>
                    <td><?= htmlspecialchars($e['category_name']) ?></td>
                    <td style="width:200px;">
                        <?= $persen ?>% (<?= $done ?>/<?= $tot ?>)
                        <div class="progress-bg"><div class="progress-fill" style="width:<?= $persen ?>%"></div></div>
                    </td>
                    <td><a href="learn.php?course_id=<?= $cid ?>" class="btn">Belajar</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 style="margin-bottom:12px;">Riwayat Nilai Kuis</h3>
        <?php if (mysqli_num_rows($quiz_history) == 0): ?>
            <p style="color:#666;">Belum ada kuis yang dikerjakan.</p>
        <?php else: ?>
            <table>
                <tr>
                    <th>Kuis</th>
                    <th>Kelas</th>
                    <th>Nilai</th>
                    <th>Waktu</th>
                </tr>
                <?php while ($q = mysqli_fetch_assoc($quiz_history)): ?>
                <tr>
                    <td><?= htmlspecialchars($q['quiz_title']) ?></td>
                    <td><?= htmlspecialchars($q['course_title']) ?></td>
                    <td><strong><?= $q['score'] ?> / 100</strong></td>
                    <td><?= $q['submitted_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
