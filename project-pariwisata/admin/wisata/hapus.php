<?php
include '../../config/koneksi.php';

if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}

$id_wisata = isset($_GET['id']) ? $koneksi->real_escape_string($_GET['id']) : 0;

$query_foto = "SELECT foto FROM wisata WHERE id_wisata = '$id_wisata'";
$result_foto = $koneksi->query($query_foto);
$data_foto = $result_foto->fetch_assoc();

if ($data_foto) {
    $query_hapus = "DELETE FROM wisata WHERE id_wisata = '$id_wisata'";
    if ($koneksi->query($query_hapus)) {
        $target_dir = "../../public/img/";
        if (file_exists($target_dir . $data_foto['foto'])) { 
            unlink($target_dir . $data_foto['foto']);
        }
        
        header('Location: index.php?status=success');
        exit;
    } else {
        header('Location: index.php?status=error');
        exit;
    }
} else {
    header('Location: index.php?status=notfound');
    exit;
}
?>