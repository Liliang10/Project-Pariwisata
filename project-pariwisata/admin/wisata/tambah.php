<?php 
include '../../config/koneksi.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

$message = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_admin = $_SESSION['admin_id'];
    $nama = $koneksi->real_escape_string($_POST['nama']);
    $deskripsi = $koneksi->real_escape_string($_POST['deskripsi']);
    $alamat = $koneksi->real_escape_string($_POST['alamat']);
    $telepon = $koneksi->real_escape_string($_POST['telepon'] ?? ''); 

    if (empty($_FILES['foto']['name'])) {
        $message[] = ["type" => "error", "text" => "Foto wajib diunggah."];
        goto end_upload_logic;
    }

    $foto_name_original = $_FILES['foto']['name'];
    $foto_tmp = $_FILES['foto']['tmp_name'];

    $ekstensi_valid = ['jpg', 'jpeg', 'png'];
    $ekstensi_file = strtolower(pathinfo($foto_name_original, PATHINFO_EXTENSION));
    
    if (!in_array($ekstensi_file, $ekstensi_valid)) {
        $message[] = ["type" => "error", "text" => "Format file tidak diizinkan. Hanya JPG, JPEG, dan PNG yang diizinkan."];
        goto end_upload_logic; 
    }

    if ($_FILES['foto']['size'] > 5000000) { 
        $message[] = ["type" => "error", "text" => "Ukuran file terlalu besar (maksimal 5MB)."];
        goto end_upload_logic;
    }

    $foto_name = time() . '_' . basename($foto_name_original);
    $target_dir = "../../public/img/";
    $target_file = $target_dir . $foto_name;
    
    if (move_uploaded_file($foto_tmp, $target_file)) {
        $query = "INSERT INTO wisata (id_admin, nama, foto, deskripsi, alamat, telepon) 
                  VALUES ('$id_admin', '$nama', '$foto_name', '$deskripsi', '$alamat', '$telepon')"; 

        if ($koneksi->query($query)) {
            $_POST = [];
            $message[] = ["type" => "success", "text" => "Data Wisata berhasil diinput. Silakan input data lainnya."];
        } else {
            $message[] = ["type" => "error", "text" => "Gagal menyimpan data: " . $koneksi->error];
            unlink($target_file);
        }
    } else {
        $message[] = ["type" => "error", "text" => "Gagal mengunggah foto. Cek izin tulis folder /public/img/"];
    }

    end_upload_logic:
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Wisata</title>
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
                <h1>Input Data Informasi Wisata</h1>
                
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
                    <input type="text" name="nama" required value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
                    
                    <label for="foto">Foto (JPG, JPEG, PNG - Maks. 5MB):</label> 
                    <input type="file" name="foto" required> 
                    
                    <label for="deskripsi">Deskripsi:</label>
                    <textarea name="deskripsi" required><?php echo isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?></textarea>
                    
                    <label for="alamat">Alamat:</label>
                    <input type="text" name="alamat" required value="<?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?>">
                    
                    <label for="telepon">Nomor HP (WhatsApp):</label> 
                    <input type="text" name="telepon" required value="<?php echo isset($_POST['telepon']) ? htmlspecialchars($_POST['telepon']) : ''; ?>">
                    
                    <button type="submit" class="btn btn-submit">Simpan Data Wisata</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>