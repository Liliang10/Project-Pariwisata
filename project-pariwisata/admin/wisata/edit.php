<?php 
include '../../config/koneksi.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

$id_wisata = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : 0;
$message = [];

$query_lama = "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'";
$result_lama = $koneksi->query($query_lama);
$data_lama = $result_lama->fetch_assoc();

if(!$data_lama) {
    die("Data Wisata tidak ditemukan.");
}

$data_form = $data_lama;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telepon = $koneksi->real_escape_string($_POST['telepon'] ?? '');

    $foto_lama = $data_lama['foto']; 
    $foto_baru = $foto_lama;

    if (!empty($_FILES['foto']['name'])) { 
        $ekstensi_valid = ['jpg', 'jpeg', 'png'];
        $ekstensi_file = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

        if (!in_array($ekstensi_file, $ekstensi_valid)) {
            $message[] = ["type" => "error", "text" => "Format file baru tidak diizinkan. Hanya JPG, JPEG, dan PNG."];
            goto skip_file_upload;
        }

        if ($_FILES['foto']['size'] > 5000000) { 
            $message[] = ["type" => "error", "text" => "Ukuran file baru terlalu besar (maksimal 5MB)."];
            goto skip_file_upload;
        }

        $foto_baru = time() . '_' . basename($_FILES['foto']['name']);
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $target_dir = "../../public/img/";
        $target_file = $target_dir . $foto_baru;
        
        if (move_uploaded_file($foto_tmp, $target_file)) {
            if (!empty($foto_lama) && file_exists($target_dir . $foto_lama)) {
                unlink($target_dir . $foto_lama);
            }
        } else {
            $message[] = ["type" => "error", "text" => "Gagal mengunggah foto baru. Cek izin tulis folder /public/img/"];
            $foto_baru = $foto_lama;
        }
    }

    skip_file_upload:

    $query_update = "UPDATE wisata SET 
                        nama = '$nama', 
                        foto = '$foto_baru', 
                        deskripsi = '$deskripsi', 
                        alamat = '$alamat', 
                        telepon = '$telepon' 
                    WHERE id_wisata = '$id_wisata'";

    if ($koneksi->query($query_update)) {
        $message[] = ["type" => "success", "text" => "Data Wisata berhasil diupdate."];
        $query_lama_reload = "SELECT * FROM wisata WHERE id_wisata = '$id_wisata'";
        $data_form = $koneksi->query($query_lama_reload)->fetch_assoc();
    } else {
        $message[] = ["type" => "error", "text" => "Gagal mengupdate data: " . $koneksi->error];
        $data_form = $_POST;
        $data_form['foto'] = $foto_lama;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Wisata</title>
    <link rel="stylesheet" href="../../public/css/style.css">
    <style>
        .centered-form-wrapper {
            max-width: 400px; 
            margin: 0 auto;
        }
        .form-box h1 {
            text-align: center;
        }
        .form-box .back-button-container {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-box .back-button-container .btn {
            display: inline-block;
            width: auto;
        }
        .form-box {
            max-width: 100%; 
        }
    </style>
</head>
<body>
    <header>
        <nav style="text-align: left; padding-left: 20px;">
            <a href="../dashboard.php">📊 Dashboard</a>
            <a href="index.php">🏞️ Manajemen Wisata</a>
            <a href="../cafe/index.php">☕ Manajemen Cafe</a>
            <a href="../logout.php" style="float: right; margin-right: 20px;">🚪 Logout</a>
        </nav>
    </header>
    
    <main>
        <div class="centered-form-wrapper"> 
            <div class="form-box">
                <h1>Edit Data Informasi Wisata: <?php echo htmlspecialchars($data_form['nama']); ?></h1>
                
                <div class="back-button-container"> 
                    <a href="index.php" class="btn btn-secondary">← Kembali ke Daftar Wisata</a>
                </div>

                <?php foreach($message as $msg): ?>
                    <p style="color: <?php echo $msg['type'] == 'success' ? '#27ae60' : '#c0392b'; ?>; 
                              font-weight: bold; 
                              padding: 10px; 
                              background: <?php echo $msg['type'] == 'success' ? '#e9f7ef' : '#fbecec'; ?>; 
                              border-radius: 4px; 
                              border: 1px solid <?php echo $msg['type'] == 'success' ? '#d4edda' : '#f0b4b4'; ?>;
                              margin-bottom: 20px;">
                        <?php echo $msg['text']; ?>
                    </p>
                <?php endforeach; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <label for="nama">Nama Wisata:</label>
                    <input type="text" name="nama" value="<?php echo htmlspecialchars($data_form['nama']); ?>" required>
                    
                    <label style="margin-bottom: 15px;">Foto Saat Ini:</label>
                    <div style="margin-bottom: 20px; text-align: center;">
                        <img src="../../public/img/<?php echo htmlspecialchars($data_form['foto']); ?>" style="width: 150px; height: auto; border-radius: 6px; border: 1px solid #ccc;">
                    </div>
                    
                    <label for="foto">Ganti Foto (Kosongkan jika tidak ingin ganti):</label>
                    <input type="file" name="foto"> 
                    
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea name="deskripsi" required><?php echo htmlspecialchars($data_form['deskripsi']); ?></textarea>
                    
                    <label for="alamat">Alamat:</label>
                    <input type="text" name="alamat" value="<?php echo htmlspecialchars($data_form['alamat']); ?>" required>
                    
                    <label for="telepon">Nomor HP (WhatsApp):</label>
                    <input type="text" name="telepon" value="<?php echo htmlspecialchars($data_form['telepon']); ?>" required>
                    
                    <button type="submit" class="btn btn-submit">Update Data Wisata</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>