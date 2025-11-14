<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Login System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="index.php?page=home">Home</a>
        <a href="index.php?page=dashboard">Dashboard</a>
        <a href="index.php?page=product">Master Product</a>
        <a href="index.php?page=user">Master User</a>
        <a href="index.php?page=supplier">Master Supplier</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="index.php?page=login">Login</a>
        <a href="index.php?page=register">Register</a>
    <?php endif; ?>
</nav>

<div class="container">
<?php
// Jika belum login dan mencoba akses halaman selain login/register
if (!isset($_SESSION['user']) && isset($_GET['page']) && !in_array($_GET['page'], ['login','register'])) {
    echo "<script>alert('Silakan login terlebih dahulu!'); window.location='index.php?page=login';</script>";
    exit;
}

// Routing halaman
if (isset($_GET['page'])) {
    $page = $_GET['page'];

    if ($page === 'dashboard') {
        echo "<h2>Selamat datang, " . htmlspecialchars($_SESSION['user']['nama']) . "</h2>";

    } elseif ($page === 'product') {
        include 'product.php';

    } elseif ($page === 'user') {
        echo "<h2>Master User</h2><p>Daftar user akan tampil di sini.</p>";

    } elseif ($page === 'supplier') {
        include 'supplier.php';

    } elseif ($page === 'home') {
        echo "<h2>Halo, " . htmlspecialchars($_SESSION['user']['nama']) . "!</h2>";

    } elseif (file_exists("$page.php")) {
        include "$page.php";

    } else {
        echo "<h2>Halaman tidak ditemukan.</h2>";
    }

} else {
    echo "<h2>Selamat datang di PHP Login System</h2>";
    echo "<p>Silakan login untuk melanjutkan.</p>";
}
?>
</div>

</body>
</html>
