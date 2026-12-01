<?php
$logged_in = isset($_SESSION['user_id']);
$role = $_SESSION['role'] ?? '';
$nama_user = $_SESSION['name'] ?? '';
?>
<div class="navbar">
    <div class="container nav-flex">
        <a href="index.php" class="logo">EduSpace</a>

        <div class="nav-menu">
            <a href="index.php">Home</a>
            <a href="catalog.php">Courses</a>
            <a href="about.php">About / SDG</a>
            <?php if ($logged_in): ?>
                <?php if ($role == 'admin'): ?>
                    <a href="admin.php">Admin Dashboard</a>
                <?php else: ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="my_courses.php">My Courses</a>
                    <a href="contributions.php">My Contributions</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="nav-right">
            <?php if ($logged_in): ?>
                <a href="profile.php" class="btn-outline"><?= htmlspecialchars($nama_user) ?></a>
                <a href="logout.php" class="btn">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-outline">Sign In</a>
                <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
        </div>
    </div>
</div>
