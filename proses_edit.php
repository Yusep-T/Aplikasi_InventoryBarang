<?php

include 'config/database.php';

$id = $_POST['id'];
$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$stok = $_POST['stok'];
$harga = $_POST['harga'];

$sql = "UPDATE barang SET
        kode_barang = ?,
        nama_barang = ?,
        kategori = ?,
        stok = ?,
        harga = ?
        WHERE id = ?";

$stmt = $conn->prepare($sql);

if(!$stmt){
    die("Prepare gagal: " . $conn->error);
}

$stmt->bind_param(
    "sssidi",
    $kode_barang,
    $nama_barang,
    $kategori,
    $stok,
    $harga,
    $id
);

if($stmt->execute()){
    header("Location: index.php");
} else {
    echo "Gagal update data: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>