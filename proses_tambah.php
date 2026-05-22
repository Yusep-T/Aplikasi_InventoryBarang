<?php

include 'config/database.php';

$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$stok = $_POST['stok'];
$harga = $_POST['harga'];

/*
|--------------------------------------------------------------------------
| VALIDASI KODE BARANG
|--------------------------------------------------------------------------
| Hanya boleh huruf dan angka
*/

if (!preg_match("/^[a-zA-Z0-9]+$/", $kode_barang)) {

    echo "
        <script>
            alert('Kode barang tidak boleh mengandung simbol!');
            window.location='tambah.php';
        </script>
    ";

    exit;
}

$sql = "INSERT INTO barang
        (kode_barang, nama_barang, kategori, stok, harga)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if(!$stmt){
    die("Prepare gagal: " . $conn->error);
}

$stmt->bind_param(
    "sssid",
    $kode_barang,
    $nama_barang,
    $kategori,
    $stok,
    $harga
);

if($stmt->execute()){
    header("Location: index.php");
} else {
    echo "Gagal tambah data: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>