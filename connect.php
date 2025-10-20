<?php
// konfigurasi koneksi
$host = "localhost";
$username = "root";
$password = "";
$db = "db_modul2";
$port = 3306;

// buat koneksi
$conn = mysqli_connect($host, $username, $password, $db, $port);

// cek koneksi
if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}
echo "Koneksi Berhasil!";
?>