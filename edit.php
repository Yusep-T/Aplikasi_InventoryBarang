<?php

include 'config/database.php';

$id = $_GET['id'];

$sql = "SELECT * FROM barang WHERE id = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Edit Barang</h2>

    <form action="proses_edit.php" method="POST">

        <input type="hidden"
               name="id"
               value="<?= $data['id']; ?>">

        <div class="mb-3">
            <label>Kode Barang</label>
            <input type="text"
                   name="kode_barang"
                   value="<?= $data['kode_barang']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text"
                   name="nama_barang"
                   value="<?= $data['nama_barang']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Kategori</label>
            <input type="text"
                   name="kategori"
                   value="<?= $data['kategori']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number"
                   name="stok"
                   value="<?= $data['stok']; ?>"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number"
                   name="harga"
                   value="<?= $data['harga']; ?>"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>