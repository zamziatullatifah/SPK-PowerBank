<?php 
include '../config/koneksi.php'; 

$id = $_GET['id'] ?? 0;

// Proses Update
if(isset($_POST['update'])){
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    // Proses Upload Foto
    if($_FILES['foto']['name'] != '') {
        $foto_nama = time() . '_' . $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        move_uploaded_file($tmp_name, '../assets/img/produk/' . $foto_nama);
        mysqli_query($conn,"UPDATE alternatif SET nama_produk='$nama', foto='$foto_nama' WHERE id='$id'");
    } else {
        mysqli_query($conn,"UPDATE alternatif SET nama_produk='$nama' WHERE id='$id'");
    }

    foreach($_POST['nilai'] as $id_kriteria => $nilai){
        $val = mysqli_real_escape_string($conn, $nilai);
        // Cek apakah nilai sudah ada
        $cek = mysqli_query($conn, "SELECT * FROM nilai WHERE id_alternatif='$id' AND id_kriteria='$id_kriteria'");
        if(mysqli_num_rows($cek) > 0){
            mysqli_query($conn,"UPDATE nilai SET nilai='$val' WHERE id_alternatif='$id' AND id_kriteria='$id_kriteria'");
        } else {
            mysqli_query($conn,"INSERT INTO nilai (id_alternatif, id_kriteria, nilai) VALUES ('$id', '$id_kriteria', '$val')");
        }
    }

    echo "<script>alert('Data berhasil diupdate!'); window.location='alternatif.php';</script>";
}

// Ambil data alternatif
$alt = mysqli_query($conn, "SELECT * FROM alternatif WHERE id='$id'");
if(mysqli_num_rows($alt) == 0){
    die("Data tidak ditemukan!");
}
$data_alt = mysqli_fetch_assoc($alt);

// Ambil nilai existing
$nilai_arr = [];
$q_nilai = mysqli_query($conn, "SELECT * FROM nilai WHERE id_alternatif='$id'");
while($row = mysqli_fetch_assoc($q_nilai)){
    $nilai_arr[$row['id_kriteria']] = $row['nilai'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data - SPK SAW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="content">
    <div class="topbar">
        <div class="topbar-title">
            <h4><i class="fas fa-edit me-2"></i> Edit Data Power Bank</h4>
            <small>Ubah nama atau nilai kriteria</small>
        </div>
    </div>

    <div class="card p-4">
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Produk</label>
                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data_alt['nama_produk']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Foto Produk</label>
                <?php if(!empty($data_alt['foto'])): ?>
                    <div class="mb-2">
                        <img src="../assets/img/produk/<?= htmlspecialchars($data_alt['foto']) ?>" alt="<?= htmlspecialchars($data_alt['nama_produk']) ?>" style="max-width: 150px; border-radius: 8px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="foto" class="form-control" accept="image/*">
                <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto.</small>
            </div>

            <hr class="my-4">
            <h6 class="fw-bold mb-3">Nilai Kriteria</h6>

            <div class="row">
                <?php
                $kriteria = mysqli_query($conn,"SELECT * FROM kriteria ORDER BY kode ASC");
                while($k = mysqli_fetch_array($kriteria)){
                    $val_existing = $nilai_arr[$k['id']] ?? '';
                ?>
                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <span class="badge bg-secondary"><?= $k['kode'] ?></span> <?= $k['nama'] ?>
                        <?php
                        if($k['kode'] == 'C1') echo "<small class='text-muted'>(Watt)</small>";
                        elseif($k['kode'] == 'C2') echo "<small class='text-muted'>(Gram)</small>";
                        elseif($k['kode'] == 'C3') echo "<small class='text-muted'>(mAh)</small>";
                        elseif($k['kode'] == 'C4') echo "<small class='text-muted'>(Rp)</small>";
                        elseif($k['kode'] == 'C5') echo "<small class='text-muted'>(Port)</small>";
                        ?>
                    </label>
                    <input type="number" step="any" name="nilai[<?= $k['id'] ?>]" class="form-control" value="<?= $val_existing ?>" required>
                </div>
                <?php } ?>
            </div>

            <div class="mt-4">
                <button type="submit" name="update" class="btn btn-primary main-btn">
                    <i class="fas fa-save me-1"></i> Update Data
                </button>
                <a href="alternatif.php" class="btn btn-light ms-2">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
