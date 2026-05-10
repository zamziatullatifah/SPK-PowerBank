<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS SENDIRI -->
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="content"> <!-- 🔥 INI PENTING -->

    <div class="topbar">
        <div class="topbar-title">
            <h4><i class="fas fa-calculator me-2"></i> Perhitungan Metode SAW</h4>
            <small>Detail langkah perhitungan dari matriks hingga normalisasi</small>
        </div>
    </div>

<?php
// ambil kriteria
$kriteria = mysqli_query($conn,"SELECT * FROM kriteria");
$k = [];
while($row = mysqli_fetch_array($kriteria)){
    $k[$row['id']] = $row;
}

// ambil alternatif + nilai
$alternatif = mysqli_query($conn,"SELECT * FROM alternatif");
$data = [];
while($a = mysqli_fetch_array($alternatif)){
    $id_alt = $a['id'];
    $nilai = mysqli_query($conn,"SELECT * FROM nilai WHERE id_alternatif='$id_alt'");
    while($n = mysqli_fetch_array($nilai)){
        $data[$id_alt][$n['id_kriteria']] = $n['nilai'];
    }
}

if(empty($data)){
    echo "<div class='alert alert-warning'>Belum ada data alternatif</div>";
    echo "</div></body></html>";
    exit;
}
?>

    <div class="card p-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-balance-scale"></i> Bobot Preferensi Kriteria</h5>
        <p class="text-muted small">Tahap pertama dalam metode SAW adalah menentukan kriteria dan bobot. Bobot ini akan digunakan sebagai pengali pada nilai normalisasi nanti.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot (W)</th>
                        <th>Tipe Kriteria</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($k as $krit){ ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= $krit['kode'] ?></span></td>
                    <td><?= $krit['nama'] ?></td>
                    <td><?= $krit['bobot'] * 100 ?>% (<?= $krit['bobot'] ?>)</td>
                    <td>
                        <?php if($krit['tipe']=='benefit'): ?>
                            <span class="badge bg-success">Benefit</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Cost</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-table"></i> Matriks Keputusan (X)</h5>
        <p class="text-muted small">Matriks ini berisi data asli atau nilai mentah dari setiap alternatif berdasarkan masing-masing kriteria sebelum dilakukan proses normalisasi.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php foreach($k as $krit){ ?>
                            <th><?= $krit['kode'] ?></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($data as $id_alt => $krit){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                ?>
                <tr>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <?php foreach($k as $id_k => $krt){ ?>
                        <td><?= $krit[$id_k] ?? 0 ?></td>
                    <?php } ?>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

<?php
// max & min
$max=[]; $min=[];
foreach($data as $krit){
    foreach($krit as $id_k => $nilai){
        $max[$id_k] = isset($max[$id_k]) ? max($max[$id_k], $nilai) : $nilai;
        $min[$id_k] = isset($min[$id_k]) ? min($min[$id_k], $nilai) : $nilai;
    }
}

// normalisasi
$normal=[];
foreach($data as $id_alt => $krit){
    foreach($krit as $id_k => $nilai){
        if($k[$id_k]['tipe']=='benefit'){
            $normal[$id_alt][$id_k] = $nilai/$max[$id_k];
        } else {
            $normal[$id_alt][$id_k] = $min[$id_k]/$nilai;
        }
    }
}
?>

    <div class="card p-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-percentage"></i> Matriks Normalisasi (R)</h5>
        <p class="text-muted small">
            Tahap ini mengubah nilai asli menjadi skala 0 - 1. 
            <br>• Untuk kriteria <b>Benefit</b>: Nilai dibagi dengan Nilai Maksimal kriteria tersebut.
            <br>• Untuk kriteria <b>Cost</b>: Nilai Minimal kriteria dibagi dengan Nilai tersebut.
        </p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <?php foreach($k as $krit){ ?>
                            <th><?= $krit['kode'] ?></th>
                        <?php } ?>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($normal as $id_alt => $krit){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                ?>
                <tr>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <?php foreach($k as $id_k => $krt){ ?>
                        <td><?= round($krit[$id_k], 3) ?></td>
                    <?php } ?>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- TOMBOL LIHAT PERHITUNGAN MATEMATIKA -->
        <div class="mt-3 mb-4 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRumus" aria-expanded="false" aria-controls="collapseRumus">
                <i class="fas fa-square-root-alt me-1"></i> Lihat Penjabaran Rumus Normalisasi
            </button>
        </div>

        <!-- ISI PENJABARAN RUMUS -->
        <div class="collapse mb-4" id="collapseRumus">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <h6 class="fw-bold mb-3" style="color: #556b2f;"><i class="fas fa-info-circle"></i> Detail Penjabaran Rumus:</h6>
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($data as $id_alt => $krit){ 
                        $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                        echo "<strong class='text-dark mt-2 d-block'>Alternatif: {$nama['nama_produk']}</strong>";
                        echo "<ul class='mb-2' style='list-style-type: none; padding-left: 10px;'>";
                        foreach($k as $id_k => $krt){
                            $nilai_asli = $krit[$id_k] ?? 0;
                            if($krt['tipe'] == 'benefit') {
                                $rumus = "$nilai_asli / {$max[$id_k]} <small>(Max C{$id_k})</small>";
                            } else {
                                $rumus = "{$min[$id_k]} <small>(Min C{$id_k})</small> / $nilai_asli";
                            }
                            $hasil_norm = round($normal[$id_alt][$id_k], 3);
                            echo "<li><i class='fas fa-caret-right text-success'></i> <b>{$krt['kode']} (" . ucfirst($krt['tipe']) . ")</b> : &nbsp; $rumus = <b>$hasil_norm</b></li>";
                        }
                        echo "</ul>";
                    } ?>
                </div>
            </div>
        </div>

        <!-- <div class="mt-2 text-center">
            <a href="hasil.php" class="btn btn-primary main-btn rounded-pill px-4 py-2">
                Lihat Hasil Akhir (Ranking) <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div> -->
    </div>

<?php
// hitung hasil akhir
$hasil = [];
foreach($normal as $id_alt => $krit){
    $total = 0;
    foreach($k as $id_k => $krt){
        $total += $krit[$id_k] * $krt['bobot'];
    }
    $hasil[$id_alt] = $total;
}
?>

    <div class="card p-4 mt-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-trophy"></i> Perhitungan Nilai Akhir (V)</h5>
        <p class="text-muted small">Tahap akhir adalah mengalikan setiap nilai normalisasi (R) dengan bobot kriteria (W), kemudian menjumlahkannya untuk mendapatkan skor akhir.</p>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width: 20%;">Alternatif</th>
                        <th>Penjabaran Perhitungan (Nilai Normalisasi × Bobot)</th>
                        <th style="width: 15%;">Total Skor (V)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($hasil as $id_alt => $skor){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                ?>
                <tr>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <td class="small text-muted" style="line-height: 1.8;">
                        <?php 
                        $rumus_akhir = [];
                        foreach($k as $id_k => $krt){
                            $nilai_norm = round($normal[$id_alt][$id_k], 3);
                            $bobot = $krt['bobot'];
                            $kode = $krt['kode'];
                            $rumus_akhir[] = "($nilai_norm &times; $bobot) <small>[$kode]</small>";
                        }
                        echo implode(" + ", $rumus_akhir);
                        ?>
                    </td>
                    <td class="fw-bold text-success text-center" style="font-size: 1.1rem;"><?= round($skor, 4) ?></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 text-center">
            <a href="hasil.php" class="btn btn-primary main-btn rounded-pill px-4 py-2">
                Lihat Hasil Akhir (Ranking) <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

</div>

<!-- Bootstrap JS untuk Collapse -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>