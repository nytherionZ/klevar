<?php
include 'koneksi.php';

$q = trim($_GET['q'] ?? '');
$cat_id = (int)($_GET['category'] ?? 0);
$level = $_GET['level'] ?? '';

$where = "courses.status = 'published'";
if ($q != '') {
    $q_safe = mysqli_real_escape_string($conn, $q);
    $where .= " AND (courses.title LIKE '%$q_safe%' OR courses.description LIKE '%$q_safe%')";
}
if ($cat_id > 0) {
    $where .= " AND courses.category_id = $cat_id";
}
if ($level != '') {
    $lv_safe = mysqli_real_escape_string($conn, $level);
    $where .= " AND courses.level = '$lv_safe'";
}

$courses = mysqli_query($conn, "
    SELECT courses.*, categories.name AS category_name, users.name AS author_name
    FROM courses
    JOIN categories ON courses.category_id = categories.id
    JOIN users ON courses.author_id = users.id
    WHERE $where
    ORDER BY courses.id DESC
");

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Kelas - EduSpace</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="hero" style="padding:26px 0;">
    <div class="container">
        <h1>Explore Our Courses</h1>
        <p>Cari kelas berdasarkan kata kunci, kategori, atau tingkat kesulitan.</p>
    </div>
</div>

<div class="container section catalog-wrap">
    <!-- Sidebar Filter -->
    <div class="card">
        <h3 style="margin-bottom:12px;">Filters</h3>
        <form method="GET" action="catalog.php">
            <div class="form-group">
                <label>Search</label>
                <input type="text" name="q" class="input" value="<?= htmlspecialchars($q) ?>" placeholder="Cari kelas...">
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" class="input">
                    <option value="">All Categories</option>
                    <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $cat['id'] ?>" <?= $cat_id == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Level</label>
                <select name="level" class="input">
                    <option value="">All Levels</option>
                    <option value="Beginner" <?= $level == 'Beginner' ? 'selected' : '' ?>>Beginner</option>
                    <option value="Intermediate" <?= $level == 'Intermediate' ? 'selected' : '' ?>>Intermediate</option>
                    <option value="Advanced" <?= $level == 'Advanced' ? 'selected' : '' ?>>Advanced</option>
                </select>
            </div>

            <button type="submit" class="btn" style="width:100%;">Apply Filters</button>
            <a href="catalog.php" class="btn-outline" style="width:100%; text-align:center; margin-top:8px;">Reset</a>
        </form>
    </div>

    <!-- Course Grid -->
    <div>
        <p style="margin-bottom:14px; color:#555; font-size:14px;">
            Menampilkan <strong><?= mysqli_num_rows($courses) ?></strong> kelas
        </p>

        <?php if (mysqli_num_rows($courses) == 0): ?>
            <div class="card">Kelas tidak ditemukan.</div>
        <?php else: ?>
            <div class="grid-3">
                <?php while ($c = mysqli_fetch_assoc($courses)): ?>
                    <div class="course-card">
                        <div class="course-banner"><?= htmlspecialchars($c['category_name']) ?></div>
                        <div class="course-body">
                            <div>
                                <span class="badge"><?= htmlspecialchars($c['level']) ?></span>
                                <span class="badge badge-free">Gratis</span>
                            </div>
                            <h3><?= htmlspecialchars($c['title']) ?></h3>
                            <p>Oleh <?= htmlspecialchars($c['author_name']) ?></p>
                            <div class="course-footer">
                                <strong style="color:#16a34a;">Free</strong>
                                <a href="course_detail.php?id=<?= $c['id'] ?>" style="color:#4f46e5; font-weight:bold;">Lihat Kelas →</a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="footer">EduSpace — Learn, Share, and Grow Together (SDG 4)</div>
</body>
</html>
