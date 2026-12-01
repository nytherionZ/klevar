<?php
include 'koneksi.php';

$courses = mysqli_query($conn, "
    SELECT courses.*, categories.name AS category_name, users.name AS author_name
    FROM courses
    JOIN categories ON courses.category_id = categories.id
    JOIN users ON courses.author_id = users.id
    WHERE courses.status = 'published'
    ORDER BY courses.id DESC
    LIMIT 6
");

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>EduSpace - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="hero">
    <div class="container">
        <h1>Explore Our Courses</h1>
        <p>Platform pembelajaran dan berbagi pengetahuan antarmahasiswa secara gratis untuk mendukung SDG 4 (Quality Education).</p>
        <a href="catalog.php" class="btn">Lihat Semua Kelas</a>
        <a href="about.php" class="btn-outline" style="margin-left:8px;">Tentang SDG 4</a>
    </div>
</div>

<div class="container section">
    <h2 style="margin-bottom:12px;">Kategori</h2>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:28px;">
        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
            <a href="catalog.php?category=<?= $cat['id'] ?>" class="btn-outline"><?= htmlspecialchars($cat['name']) ?></a>
        <?php endwhile; ?>
    </div>

    <h2 style="margin-bottom:14px;">Kelas Terbaru</h2>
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
                        <a href="course_detail.php?id=<?= $c['id'] ?>" style="color:#4f46e5; font-weight:bold;">Detail →</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="footer">EduSpace — Learn, Share, and Grow Together (SDG 4)</div>
</body>
</html>
