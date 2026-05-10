<?php include '../config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Alternatif</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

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
            <h4><i class="fas fa-box me-2"></i> Data Alternatif</h4>
            <small>Kelola data Power Bank Mini</small>
        </div>
        <div class="topbar-right">
            <a href="tambah.php" class="btn btn-primary main-btn rounded-pill px-4">
                <i class="fas fa-plus"></i> Tambah Data
            </a>
        </div>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Produk</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no=1;
            $data = mysqli_query($conn,"SELECT * FROM alternatif");
            while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if(!empty($d['foto'])): ?>
                        <img src="../assets/img/produk/<?= htmlspecialchars($d['foto']) ?>" alt="<?= htmlspecialchars($d['nama_produk']) ?>" style="max-width: 80px; border-radius: 8px;">
                    <?php else: ?>
                        <span class="text-muted small"><i>Kosong</i></span>
                    <?php endif; ?>
                </td>
                <td><?= $d['nama_produk'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin mau hapus?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php } ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>