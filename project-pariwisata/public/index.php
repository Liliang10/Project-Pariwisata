<?php 
include '../config/koneksi.php'; 

$query_wisata = "SELECT * FROM wisata ORDER BY id_wisata DESC LIMIT 6"; 
$result_wisata = $koneksi->query($query_wisata);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pariwisata - Malang Raya</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php">🏠 Home</a>
            <a href="../user/cafe.php">☕ Daftar Cafe</a>
        </nav>
    </header>

    <main>
        <h1>Daftar Destinasi Wisata Malang Raya</h1>
        <div class="list-card">
            <?php while($data = $result_wisata->fetch_assoc()): ?>
                <div class="card">
                    <img src="../public/img/<?php echo htmlspecialchars($data['foto']); ?>" alt="<?php echo htmlspecialchars($data['nama']); ?>">
                    <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($data['deskripsi']), 0, 80); ?>...</p>
                    <a href="../user/detail_wisata.php?id=<?php echo $data['id_wisata']; ?>" class="btn">Lihat Detail</a>
                </div>
            <?php endwhile; ?>
        </div>
    </main>

    <footer>
        <p style="text-align: center;">&copy; 2025 Malang Pariwisata</p>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>