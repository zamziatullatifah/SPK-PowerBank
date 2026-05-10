<?php 
include '../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS SENDIRI -->
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="content">
    <div class="topbar">
        <div class="topbar-title">
            <h4><i class="fas fa-plus-circle me-2"></i> Tambah Data Power Bank</h4>
            <small>Masukkan produk baru beserta nilainya</small>
        </div>
    </div>

<?php
// PROSES SIMPAN
if(isset($_POST['submit'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    
    // Proses Upload Foto
    $foto_nama = "";
    if($_FILES['foto']['name'] != '') {
        $foto_nama = time() . '_' . $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp_name, '../assets/img/produk/' . $foto_nama);
    }

    mysqli_query($conn,"INSERT INTO alternatif (nama_produk, foto) VALUES ('$nama', '$foto_nama')");
    $id_alt = mysqli_insert_id($conn);

    foreach($_POST['nilai'] as $id_kriteria => $nilai){
        mysqli_query($conn,"INSERT INTO nilai (id_alternatif,id_kriteria,nilai) 
                            VALUES ('$id_alt','$id_kriteria','$nilai')");
    }

    echo "<div class='alert alert-success'>Data berhasil ditambahkan</div>";
}
?>

<div class="card p-4">

<form method="POST" enctype="multipart/form-data">

    <!-- NAMA PRODUK -->
    <label>Nama Produk</label>
    <input type="text" name="nama" class="form-control" required>

    <br>

    <!-- FOTO PRODUK -->
    <label>Foto Produk</label>
    <input type="file" name="foto" class="form-control" accept="image/*">

    <br>

    <!-- INPUT KRITERIA -->
    <?php
    $kriteria = mysqli_query($conn,"SELECT * FROM kriteria");
    while($k = mysqli_fetch_array($kriteria)){
    ?>
        <label class="mt-2">
            <?= $k['nama'] ?>

            <?php
            if($k['kode'] == 'C1') echo "(Watt)";
            elseif($k['kode'] == 'C2') echo "(Gram)";
            elseif($k['kode'] == 'C3') echo "(mAh)";
            elseif($k['kode'] == 'C4') echo "(Rp)";
            elseif($k['kode'] == 'C5') echo "(Port)";
            ?>
        </label>

        <input 
            type="number" 
            step="any" 
            name="nilai[<?= $k['id'] ?>]" 
            class="form-control"
            placeholder="Masukkan nilai <?= $k['nama'] ?>"
            required
        >
    <?php } ?>

    <br>

    <button type="submit" name="submit" class="btn btn-success">
        <i class="fas fa-save"></i> Simpan
    </button>

    <a href="alternatif.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>

</form>

</div>

</div>

</body>
</html>