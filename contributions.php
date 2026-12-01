<?php
include 'koneksi.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$uid = (int)$_SESSION['user_id'];
$msg = "";

// Buat kelas baru
if (isset($_POST['buat_kelas'])) {
    $title = mysqli_real_escape_string($conn, trim($_POST['title']));
    $desc  = mysqli_real_escape_string($conn, trim($_POST['description']));
    $cat   = (int)$_POST['category_id'];
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $status = ($_POST['status'] == 'pending') ? 'pending' : 'draft';

    mysqli_query($conn, "INSERT INTO courses (category_id, author_id, title, description, level, status) VALUES ($cat, $uid, '$title', '$desc', '$level', '$status')");
    $msg = "Kelas berhasil dibuat!";
}

// Ajukan review
if (isset($_GET['ajukan'])) {
    $cid = (int)$_GET['ajukan'];
    mysqli_query($conn, "UPDATE courses SET status='pending' WHERE id=$cid AND author_id=$uid");
    header("Location: contributions.php");
    exit;
}

// Tambah materi ke kelas sendiri
if (isset($_POST['tambah_materi'])) {
    $cid   = (int)$_POST['course_id'];
    $mtitle = mysqli_real_escape_string($conn, trim($_POST['m_title']));
    $mtype  = mysqli_real_escape_string($conn, $_POST['m_type']);
    $mcont  = mysqli_real_escape_string($conn, trim($_POST['m_content']));
    $mord   = (int)$_POST['sort_order'];

    // Pastikan kelas milik user ini
    $cek = mysqli_query($conn, "SELECT status FROM courses WHERE id=$cid AND author_id=$uid");
    if ($row = mysqli_fetch_assoc($cek)) {
        mysqli_query($conn, "INSERT INTO materials (course_id, title, type, content, sort_order) VALUES ($cid, '$mtitle', '$mtype', '$mcont', $mord)");
        if ($row['status'] == 'published') {
            mysqli_query($conn, "UPDATE courses SET status='pending' WHERE id=$cid");
        }
        $msg = "Materi berhasil ditambahkan!";
    }
}

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
$my_courses = mysqli_query($conn, "
    SELECT courses.*, categories.name AS category_name
    FROM courses
    JOIN categories ON courses.category_id = categories.id
    WHERE courses.author_id = $uid
    ORDER BY courses.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Contributions - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="container section">
    <h1 style="margin-bottom:14px;">My Contributions</h1>
    <?php if ($msg): ?><div class="alert alert-ok"><?= $msg ?></div><?php endif; ?>

    <div class="grid-3" style="grid-template-columns: 1fr 1fr;">
        <!-- Form Buat Kelas -->
        <div class="card">
            <h3 style="margin-bottom:12px;">Buat Kelas Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Judul Kelas</label>
                    <input type="text" name="title" class="input" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" class="input">
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Level</label>
                    <select name="level" class="input">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="3" class="input" required></textarea>
                </div>
                <div class="form-group">
                    <label>Simpan Sebagai</label>
                    <select name="status" class="input">
                        <option value="draft">Draft</option>
                        <option value="pending">Langsung Ajukan Review (Pending)</option>
                    </select>
                </div>
                <button type="submit" name="buat_kelas" class="btn">Simpan Kelas</button>
            </form>
        </div>

        <!-- Form Tambah Materi -->
        <div class="card">
            <h3 style="margin-bottom:12px;">Tambah Materi ke Kelas</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Pilih Kelas Saya</label>
                    <select name="course_id" class="input" required>
                        <?php
                        $my_list = mysqli_query($conn, "SELECT id, title FROM courses WHERE author_id=$uid");
                        while ($mc = mysqli_fetch_assoc($my_list)):
                        ?>
                            <option value="<?= $mc['id'] ?>"><?= htmlspecialchars($mc['title']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Judul Materi</label>
                    <input type="text" name="m_title" class="input" required>
                </div>
                <div class="form-group">
                    <label>Tipe</label>
                    <select name="m_type" class="input">
                        <option value="text">Teks</option>
                        <option value="video">Link Video Embed</option>
                        <option value="pdf">Link PDF</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Urutan</label>
                    <input type="number" name="sort_order" class="input" value="1" min="1">
                </div>
                <div class="form-group">
                    <label>Isi Materi / Link</label>
                    <textarea name="m_content" rows="3" class="input" required></textarea>
                </div>
                <button type="submit" name="tambah_materi" class="btn">Tambah Materi</button>
            </form>
        </div>
    </div>

    <!-- Tabel Kontribusi -->
    <div class="card" style="margin-top:20px;">
        <h3 style="margin-bottom:12px;">Daftar Kelas Saya</h3>
        <table>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php while ($c = mysqli_fetch_assoc($my_courses)): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['title']) ?></strong></td>
                <td><?= htmlspecialchars($c['category_name']) ?></td>
                <td><span class="badge"><?= strtoupper($c['status']) ?></span></td>
                <td>
                    <?php if ($c['status'] == 'draft' || $c['status'] == 'rejected'): ?>
                        <a href="contributions.php?ajukan=<?= $c['id'] ?>" class="btn">Ajukan Review</a>
                    <?php else: ?>
                        <a href="course_detail.php?id=<?= $c['id'] ?>" class="btn-outline">Lihat</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
