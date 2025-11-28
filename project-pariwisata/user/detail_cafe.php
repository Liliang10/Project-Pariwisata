<?php 
include '../config/koneksi.php';

$id_cafe = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : 0;

$query = "SELECT * FROM cafe WHERE id_cafe = '$id_cafe'";
$result = $koneksi->query($query);
$data = $result->fetch_assoc();

if(!$data) {
    die("Data Cafe tidak ditemukan atau ID tidak valid.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Cafe: <?php echo htmlspecialchars($data['nama']); ?></title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        .detail-container {
            display: flex;
            gap: 40px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        .detail-info {
            flex-basis: 40%;
            min-width: 300px;
        }
        .detail-image {
            flex-basis: 50%;
            max-width: 600px;
        }
        .detail-image img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .deskripsi-box {
            border: none;
            padding: 20px;
            background: #ffffff; 
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-top: 15px;
        }
        .btn-group {
            margin-top: 30px;
            margin-bottom: 50px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="../public/index.php">🏠 Home</a>
            <a href="cafe.php">☕ Daftar Cafe</a> 
        </nav>
    </header>
    
    <main>
        <h1><?php echo htmlspecialchars($data['nama']); ?></h1> 
        
        <div class="detail-container">
            
            <div class="detail-image">
                <img src="../public/img/<?php echo htmlspecialchars($data['foto']); ?>" 
                    alt="Foto <?php echo htmlspecialchars($data['nama']); ?>">
            </div>

            <div class="detail-info">
                <h2>Informasi Cafe</h2>
                <p><strong>📍 Alamat:</strong> <?php echo htmlspecialchars($data['alamat']); ?></p>
                
                <div class="deskripsi-box">
                    <h3>Deskripsi:</h3>
                    <p><?php echo nl2br(htmlspecialchars($data['deskripsi'])); ?></p>
                </div>
            </div>
            
        </div>

        <div class="btn-group">
            <?php 
            if (!empty($data['telepon'])) {
                $telepon = preg_replace('/[^0-9]/', '', $data['telepon']); 
                if (substr($telepon, 0, 1) === '0') {
                    $telepon = '62' . substr($telepon, 1);
                }
                $wa_link = 'https://wa.me/' . $telepon;
                echo '<a href="' . $wa_link . '" target="_blank" class="btn btn-wa" style="margin-right: 15px;">
                        📞 Hubungi Cafe via WhatsApp
                      </a>';
            }
            ?>
            
            <a href="cafe.php" class="btn btn-secondary">← Kembali ke Daftar Cafe</a> 
        </div>
        
    </main>

    <footer style="margin-top: 50px; text-align: center;">
        <p>&copy; 2025 Malang Pariwisata</p>
    </footer>
</body>
</html>