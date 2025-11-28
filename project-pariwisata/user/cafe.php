<?php 
include '../config/koneksi.php'; 

$query_cafe = "SELECT * FROM cafe ORDER BY id_cafe DESC"; 
$result_cafe = $koneksi->query($query_cafe);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Cafe Malang Raya</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="../public/index.php">🏠 Home</a>
            <a href="cafe.php">☕ Daftar Cafe</a>
        </nav>
    </header>
    
    <main>
        <h1>Daftar Cafe dan Tempat Nongkrong Keren</h1>
        <div class="list-card">
            <?php while($data = $result_cafe->fetch_assoc()): ?>
                <div class="card">
                    <img src="../public/img/<?php echo htmlspecialchars($data['foto']); ?>" alt="<?php echo htmlspecialchars($data['nama']); ?>">
                    <h3><?php echo htmlspecialchars($data['nama']); ?></h3>
                    <p><?php echo substr(htmlspecialchars($data['deskripsi']), 0, 80); ?>...</p>
                    <a href="detail_cafe.php?id=<?php echo $data['id_cafe']; ?>" class="btn">Lihat Detail</a>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
    </body>
</html>