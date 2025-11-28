<?php
include '../config/koneksi.php'; 

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$admin_nama = isset($_SESSION['admin_nama']) ? $_SESSION['admin_nama'] : 'Super Admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header>
        <nav style="text-align: left; padding-left: 20px;">
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="wisata/index.php">🏞️ Manajemen Wisata</a>
            <a href="cafe/index.php">☕ Manajemen Cafe</a>
            <a href="logout.php" style="float: right; margin-right: 20px;">🚪 Logout</a>
        </nav>
    </header>

    <main>
        <h1>Selamat Datang, Admin <?php echo htmlspecialchars($_SESSION['admin_nama']); ?>!</h1>
        <p>Gunakan menu di atas untuk mengelola data Pariwisata dan Cafe Malang Raya.</p>
        
        </main>
</body>
</html>