<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    die("Akses ditolak! Khusus Admin. <a href='index.php'>Kembali</a>");
}

$tab = $_GET['tab'] ?? 'courses';

// Aksi Moderasi Kelas
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $cid = (int)$_GET['id'];
    $st  = mysqli_real_escape_string($conn, $_GET['set_status']);
    mysqli_query($conn, "UPDATE courses SET status='$st' WHERE id=$cid");
    header("Location: admin.php?tab=courses");
    exit;
}
if (isset($_GET['hapus_kelas'])) {
    $cid = (int)$_GET['hapus_kelas'];
    mysqli_query($conn, "DELETE FROM courses WHERE id=$cid");
    header("Location: admin.php?tab=courses");
    exit;
}

// Aksi Kategori
if (isset($_POST['tambah_kat'])) {
    $nama = mysqli_real_escape_string($conn, trim($_POST['cat_name']));
    if ($nama != '') mysqli_query($conn, "INSERT IGNORE INTO categories (name) VALUES ('$nama')");
    header("Location: admin.php?tab=categories");
    exit;
}
if (isset($_GET['hapus_kat'])) {
    $kid = (int)$_GET['hapus_kat'];
    @mysqli_query($conn, "DELETE FROM categories WHERE id=$kid");
    header("Location: admin.php?tab=categories");
    exit;
}

// Aksi Kuis & Soal
if (isset($_POST['buat_kuis'])) {
    $cid = (int)$_POST['course_id'];
    $jdl = mysqli_real_escape_string($conn, trim($_POST['quiz_title']));
    mysqli_query($conn, "INSERT INTO quizzes (course_id, title) VALUES ($cid, '$jdl')");
    header("Location: admin.php?tab=quizzes");
    exit;
}
if (isset($_POST['tambah_soal'])) {
    $qid = (int)$_POST['quiz_id'];
    $teks = mysqli_real_escape_string($conn, trim($_POST['question_text']));
    $benar = (int)$_POST['benar'];
    $opsi = $_POST['opsi'];

    mysqli_query($conn, "INSERT INTO questions (quiz_id, question_text) VALUES ($qid, '$teks')");
    $new_qid = mysqli_insert_id($conn);
    foreach ($opsi as $i => $o) {
        $o_safe = mysqli_real_escape_string($conn, trim($o));
        $is_c = ($i == $benar) ? 1 : 0;
        mysqli_query($conn, "INSERT INTO answers (question_id, answer_text, is_correct) VALUES ($new_qid, '$o_safe', $is_c)");
    }
    header("Location: admin.php?tab=quizzes");
    exit;
}

// Aksi Diskusi & User
if (isset($_GET['hapus_diskusi'])) {
    $did = (int)$_GET['hapus_diskusi'];
    mysqli_query($conn, "DELETE FROM discussions WHERE id=$did");
    header("Location: admin.php?tab=discussions");
    exit;
}
if (isset($_GET['hapus_user'])) {
    $uid = (int)$_GET['hapus_user'];
    if ($uid != (int)$_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id=$uid");
    }
    header("Location: admin.php?tab=users");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <h1 style="margin-bottom:14px;">Admin Dashboard</h1>

    <div class="tabs">
        <a href="admin.php?tab=courses" class="<?= $tab=='courses' ? 'active' : '' ?>">Moderasi Kelas</a>
        <a href="admin.php?tab=categories" class="<?= $tab=='categories' ? 'active' : '' ?>">Kategori</a>
        <a href="admin.php?tab=quizzes" class="<?= $tab=='quizzes' ? 'active' : '' ?>">Kuis &amp; Soal</a>
        <a href="admin.php?tab=discussions" class="<?= $tab=='discussions' ? 'active' : '' ?>">Moderasi Diskusi</a>
        <a href="admin.php?tab=users" class="<?= $tab=='users' ? 'active' : '' ?>">Pengguna</a>
    </div>

    <?php if ($tab == 'courses'): ?>
        <div class="card">
            <h3 style="margin-bottom:12px;">Daftar &amp; Moderasi Kelas</h3>
            <table>
                <tr><th>Judul</th><th>Kontributor</th><th>Status</th><th>Aksi</th></tr>
                <?php
                $res = mysqli_query($conn, "SELECT courses.*, users.name AS author_name FROM courses JOIN users ON courses.author_id=users.id ORDER BY courses.id DESC");
                while ($c = mysqli_fetch_assoc($res)):
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['title']) ?></strong></td>
                    <td><?= htmlspecialchars($c['author_name']) ?></td>
                    <td><span class="badge"><?= strtoupper($c['status']) ?></span></td>
                    <td>
                        <a href="admin.php?set_status=published&id=<?= $c['id'] ?>" class="btn btn-green">Publish</a>
                        <a href="admin.php?set_status=rejected&id=<?= $c['id'] ?>" class="btn btn-gray">Reject</a>
                        <a href="admin.php?hapus_kelas=<?= $c['id'] ?>" class="btn btn-red" onclick="return confirm('Hapus kelas?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    <?php elseif ($tab == 'categories'): ?>
        <div class="card">
            <h3 style="margin-bottom:12px;">Tambah Kategori</h3>
            <form method="POST" style="display:flex; gap:10px; max-width:450px; margin-bottom:20px;">
                <input type="text" name="cat_name" class="input" placeholder="Nama kategori baru" required>
                <button type="submit" name="tambah_kat" class="btn">Tambah</button>
            </form>
            <table>
                <tr><th>Nama Kategori</th><th>Aksi</th></tr>
                <?php
                $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                while ($k = mysqli_fetch_assoc($cats)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($k['name']) ?></td>
                    <td><a href="admin.php?hapus_kat=<?= $k['id'] ?>" class="btn btn-red" onclick="return confirm('Hapus kategori?')">Hapus</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    <?php elseif ($tab == 'quizzes'): ?>
        <div class="card">
            <h3 style="margin-bottom:12px;">Buat Kuis Baru</h3>
            <form method="POST" style="max-width:500px;">
                <div class="form-group">
                    <label>Pilih Kelas</label>
                    <select name="course_id" class="input">
                        <?php $cs = mysqli_query($conn, "SELECT id, title FROM courses"); while ($c = mysqli_fetch_assoc($cs)): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Judul Kuis</label>
                    <input type="text" name="quiz_title" class="input" required>
                </div>
                <button type="submit" name="buat_kuis" class="btn">Buat Kuis</button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-bottom:12px;">Tambah Soal Pilihan Ganda</h3>
            <form method="POST" style="max-width:550px;">
                <div class="form-group">
                    <label>Pilih Kuis</label>
                    <select name="quiz_id" class="input">
                        <?php $qs = mysqli_query($conn, "SELECT id, title FROM quizzes"); while ($q = mysqli_fetch_assoc($qs)): ?>
                            <option value="<?= $q['id'] ?>"><?= htmlspecialchars($q['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Pertanyaan</label>
                    <textarea name="question_text" rows="2" class="input" required></textarea>
                </div>
                <?php for ($i=0; $i<3; $i++): ?>
                    <div class="form-group" style="display:flex; gap:8px; align-items:center;">
                        <input type="radio" name="benar" value="<?= $i ?>" <?= $i==0 ? 'checked' : '' ?>>
                        <input type="text" name="opsi[]" class="input" placeholder="Pilihan <?= $i+1 ?>" required>
                    </div>
                <?php endfor; ?>
                <button type="submit" name="tambah_soal" class="btn">Tambah Soal</button>
            </form>
        </div>

    <?php elseif ($tab == 'discussions'): ?>
        <div class="card">
            <h3 style="margin-bottom:12px;">Moderasi Diskusi</h3>
            <table>
                <tr><th>Kelas</th><th>User</th><th>Pesan</th><th>Aksi</th></tr>
                <?php
                $ds = mysqli_query($conn, "SELECT discussions.*, users.name AS uname, courses.title AS ctitle FROM discussions JOIN users ON discussions.user_id=users.id JOIN courses ON discussions.course_id=courses.id ORDER BY discussions.id DESC");
                while ($d = mysqli_fetch_assoc($ds)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($d['ctitle']) ?></td>
                    <td><?= htmlspecialchars($d['uname']) ?></td>
                    <td><?= htmlspecialchars($d['message']) ?></td>
                    <td><a href="admin.php?hapus_diskusi=<?= $d['id'] ?>" class="btn btn-red">Hapus</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    <?php elseif ($tab == 'users'): ?>
        <div class="card">
            <h3 style="margin-bottom:12px;">Daftar Pengguna</h3>
            <table>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
                <?php
                $us = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                while ($u = mysqli_fetch_assoc($us)):
                ?>
                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge"><?= strtoupper($u['role']) ?></span></td>
                    <td>
                        <?php if ($u['id'] != $_SESSION['user_id']): ?>
                            <a href="admin.php?hapus_user=<?= $u['id'] ?>" class="btn btn-red" onclick="return confirm('Hapus user?')">Hapus</a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
