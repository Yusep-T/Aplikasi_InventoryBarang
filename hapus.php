<?php

include 'config/database.php';

$id = $_GET['id'];

$sql = "DELETE FROM barang WHERE id = ?";

$stmt = $conn->prepare($sql);

if(!$stmt){
    die("Prepare gagal: " . $conn->error);
}

$stmt->bind_param("i", $id);

if($stmt->execute()){
    header("Location: index.php");
} else {
    echo "Gagal hapus data: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>