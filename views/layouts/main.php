<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Sistem Ujian Online' ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <a href="index.php?page=dashboard"><?= $appName ?? 'Sistem Ujian Online' ?></a>
            </div>
            <ul class="navbar-menu">
                <?php if (isset($user) && $user): ?>
                    <li><a href="index.php?page=dashboard">Dashboard</a></li>
                    <?php if ($user['role'] === 'student'): ?>
                        <li><a href="index.php?page=available-exams">Ujian Tersedia</a></li>
                        <li><a href="index.php?page=my-results">Hasil Saya</a></li>
                    <?php else: ?>
                        <li><a href="index.php?page=exams">Kelola Ujian</a></li>
                    <?php endif; ?>
                    <li><a href="index.php?page=logout">Logout</a></li>
                <?php else: ?>
                    <li><a href="index.php?page=login">Login</a></li>
                    <li><a href="index.php?page=register">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="container mt-4">
        <?php if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (session_status() === PHP_SESSION_ACTIVE && isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </main>

    <footer class="footer mt-4">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Sistem Ujian Online</p>
        </div>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
