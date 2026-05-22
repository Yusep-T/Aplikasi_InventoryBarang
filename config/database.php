<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "inventory_db";

// Membuat koneksi
$conn = new mysqli($host, $user, $password, $database);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Optional
// echo "Koneksi berhasil";

?>