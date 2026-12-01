<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid = (int)$_SESSION['user_id'];
$course_id = (int)($_GET['course_id'] ?? 0);
$quiz_id   = (int)($_GET['quiz_id'] ?? 0);

$enr = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM enrollments WHERE user_id=$uid AND course_id=$course_id"));
if (!$enr) {
    header("Location: course_detail.php?id=$course_id");
    exit;
}
$enrollment_id = (int)$enr['id'];

$quiz = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM quizzes WHERE id=$quiz_id AND course_id=$course_id"));
if (!$quiz) { die("Kuis tidak ditemukan."); }

$q_res = mysqli_query($conn, "SELECT * FROM questions WHERE quiz_id=$quiz_id ORDER BY id ASC");
$questions = [];
while ($row = mysqli_fetch_assoc($q_res)) {
    $qid = (int)$row['id'];
    $a_res = mysqli_query($conn, "SELECT * FROM answers WHERE question_id=$qid ORDER BY id ASC");
    $row['answers'] = [];
    while ($a = mysqli_fetch_assoc($a_res)) {
        $row['answers'][] = $a;
    }
    $questions[] = $row;
}

$hasil_skor = null;
if (isset($_POST['submit_quiz']) && count($questions) > 0) {
    $benar = 0;
    $pilihan = $_POST['jawaban'] ?? [];
    foreach ($questions as $q) {
        $chosen = (int)($pilihan[$q['id']] ?? 0);
        foreach ($q['answers'] as $a) {
            if ((int)$a['id'] == $chosen && (int)$a['is_correct'] == 1) {
                $benar++;
            }
        }
    }
    $hasil_skor = round(($benar / count($questions)) * 100);
    mysqli_query($conn, "INSERT INTO quiz_results (enrollment_id, quiz_id, score) VALUES ($enrollment_id, $quiz_id, $hasil_skor)");
}

$riwayat = mysqli_query($conn, "SELECT * FROM quiz_results WHERE enrollment_id=$enrollment_id AND quiz_id=$quiz_id ORDER BY submitted_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuis - <?= htmlspecialchars($quiz['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section" style="max-width:760px;">
    <a href="learn.php?course_id=<?= $course_id ?>" class="btn-outline" style="margin-bottom:14px;">← Kembali ke Materi</a>
    <h2 style="margin-bottom:14px;"><?= htmlspecialchars($quiz['title']) ?></h2>

    <?php if ($hasil_skor !== null): ?>
        <div class="alert alert-ok">Kuis selesai! Nilai kamu: <strong><?= $hasil_skor ?> / 100</strong></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST">
            <?php foreach ($questions as $idx => $q): ?>
                <div style="margin-bottom:18px;">
                    <p style="font-weight:bold; margin-bottom:8px;"><?= ($idx+1) ?>. <?= htmlspecialchars($q['question_text']) ?></p>
                    <?php foreach ($q['answers'] as $a): ?>
                        <label style="display:block; margin-bottom:5px; cursor:pointer;">
                            <input type="radio" name="jawaban[<?= $q['id'] ?>]" value="<?= $a['id'] ?>" required>
                            <?= htmlspecialchars($a['answer_text']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            <button type="submit" name="submit_quiz" class="btn">Submit Jawaban</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-bottom:10px;">Riwayat Percobaan</h3>
        <table>
            <tr><th>Nilai</th><th>Waktu</th></tr>
            <?php while ($r = mysqli_fetch_assoc($riwayat)): ?>
                <tr>
                    <td><strong><?= $r['score'] ?> / 100</strong></td>
                    <td><?= $r['submitted_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
