<?php
$host     = "localhost";
$username = "root";
$password = "";
$database = "pariwisata"; 

$koneksi = new mysqli($host, $username, $password, $database);

if ($koneksi->connect_error) {
    die("Koneksi Database Gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");

session_start();
?>