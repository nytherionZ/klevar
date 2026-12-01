<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$course_id = (int)($_GET['course_id'] ?? 0);

// Cek apakah sudah enroll
$enr_res = mysqli_query($conn, "SELECT * FROM enrollments WHERE user_id=$uid AND course_id=$course_id");
$enr = mysqli_fetch_assoc($enr_res);
if (!$enr && ($_SESSION['role'] ?? '') != 'admin') {
    header("Location: course_detail.php?id=$course_id");
    exit;
}
$enrollment_id = $enr ? (int)$enr['id'] : 0;

$course = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM courses WHERE id=$course_id"));

// Tandai materi selesai
if (isset($_POST['selesai_id']) && $enrollment_id > 0) {
    $mid = (int)$_POST['selesai_id'];
    mysqli_query($conn, "INSERT IGNORE INTO learning_progress (enrollment_id, material_id) VALUES ($enrollment_id, $mid)");
    header("Location: learn.php?course_id=$course_id&material_id=$mid");
    exit;
}

// Ambil semua materi
$mat_res = mysqli_query($conn, "SELECT * FROM materials WHERE course_id=$course_id ORDER BY sort_order ASC, id ASC");
$materials = [];
while ($row = mysqli_fetch_assoc($mat_res)) {
    $materials[] = $row;
}

// Ambil materi yg sudah selesai
$done_ids = [];
if ($enrollment_id > 0) {
    $d_res = mysqli_query($conn, "SELECT material_id FROM learning_progress WHERE enrollment_id=$enrollment_id");
    while ($d = mysqli_fetch_assoc($d_res)) {
        $done_ids[] = (int)$d['material_id'];
    }
}

$active_id = (int)($_GET['material_id'] ?? 0);
$active_mat = $materials[0] ?? null;
foreach ($materials as $m) {
    if ((int)$m['id'] == $active_id) {
        $active_mat = $m;
        break;
    }
}

$tot = count($materials);
$persen = $tot > 0 ? round((count($done_ids) / $tot) * 100) : 0;
$quizzes = mysqli_query($conn, "SELECT * FROM quizzes WHERE course_id=$course_id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Belajar - <?= htmlspecialchars($course['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
        <h2><?= htmlspecialchars($course['title']) ?></h2>
        <div>
            <a href="discussion.php?course_id=<?= $course_id ?>" class="btn-outline">Diskusi Kelas</a>
            <a href="my_courses.php" class="btn-outline">← My Courses</a>
        </div>
    </div>

    <div class="catalog-wrap">
        <!-- Sidebar Materi -->
        <div class="card">
            <h4>Progres: <?= $persen ?>%</h4>
            <div class="progress-bg"><div class="progress-fill" style="width:<?= $persen ?>%"></div></div>

            <h4 style="margin:14px 0 8px;">Daftar Materi</h4>
            <?php foreach ($materials as $i => $m):
                $sudah = in_array((int)$m['id'], $done_ids);
            ?>
                <a href="learn.php?course_id=<?= $course_id ?>&material_id=<?= $m['id'] ?>"
                   style="display:block; padding:8px; margin-bottom:6px; border:1px solid #ddd; border-radius:6px; font-size:13px; background:<?= ($active_mat && $active_mat['id'] == $m['id']) ? '#eef2ff' : '#fff' ?>;">
                    <?= ($i+1) ?>. <?= htmlspecialchars($m['title']) ?> <?= $sudah ? '✅' : '' ?>
                </a>
            <?php endforeach; ?>

            <h4 style="margin:16px 0 8px;">Kuis</h4>
            <?php while ($qz = mysqli_fetch_assoc($quizzes)): ?>
                <a href="quiz.php?course_id=<?= $course_id ?>&quiz_id=<?= $qz['id'] ?>" class="btn" style="width:100%; text-align:center; margin-bottom:6px;">
                    Kerjakan: <?= htmlspecialchars($qz['title']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <!-- Konten Materi -->
        <div class="card">
            <?php if (!$active_mat): ?>
                <p>Belum ada materi di kelas ini.</p>
            <?php else: ?>
                <span class="badge"><?= strtoupper($active_mat['type']) ?></span>
                <h2 style="margin:10px 0 14px;"><?= htmlspecialchars($active_mat['title']) ?></h2>

                <?php if ($active_mat['type'] == 'video'): ?>
                    <iframe width="100%" height="360" src="<?= htmlspecialchars($active_mat['content']) ?>" frameborder="0" allowfullscreen></iframe>
                <?php elseif ($active_mat['type'] == 'pdf'): ?>
                    <p>Buka dokumen PDF: <a href="<?= htmlspecialchars($active_mat['content']) ?>" target="_blank" style="color:#4f46e5; font-weight:bold; text-decoration:underline;">Klik di sini</a></p>
                <?php else: ?>
                    <div style="background:#f9fafb; padding:16px; border-radius:8px; white-space:pre-line;">
                        <?= htmlspecialchars($active_mat['content']) ?>
                    </div>
                <?php endif; ?>

                <div style="margin-top:20px;">
                    <?php if (in_array((int)$active_mat['id'], $done_ids)): ?>
                        <span class="badge badge-free" style="padding:6px 12px;">✓ Materi Sudah Selesai</span>
                    <?php elseif ($enrollment_id > 0): ?>
                        <form method="POST">
                            <input type="hidden" name="selesai_id" value="<?= $active_mat['id'] ?>">
                            <button type="submit" class="btn btn-green">✓ Tandai Selesai</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
