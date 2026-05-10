<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan SMART</title>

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
            <h4><i class="fas fa-calculator me-2"></i> Perhitungan Metode SMART</h4>
            <small>Simple Multi Attribute Rating Technique</small>
        </div>
    </div>

<?php
// ambil kriteria
$kriteria = mysqli_query($conn,"SELECT * FROM kriteria");
$k = [];
$total_bobot_awal = 0;
while($row = mysqli_fetch_array($kriteria)){
    $k[$row['id']] = $row;
    $total_bobot_awal += $row['bobot'];
}

// normalisasi bobot
$w = [];
foreach($k as $id_k => $krt) {
    $w[$id_k] = $krt['bobot'] / $total_bobot_awal;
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

// max & min untuk tiap kriteria
$max=[]; $min=[];
foreach($data as $krit){
    foreach($krit as $id_k => $nilai){
        $max[$id_k] = isset($max[$id_k]) ? max($max[$id_k], $nilai) : $nilai;
        $min[$id_k] = isset($min[$id_k]) ? min($min[$id_k], $nilai) : $nilai;
    }
}
?>

    <div class="card p-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-balance-scale"></i> Normalisasi Bobot Kriteria</h5>
        <p class="text-muted small">Langkah awal metode SMART adalah mengubah bobot kriteria menjadi rentang 0 hingga 1. Caranya dengan membagi bobot setiap kriteria dengan total seluruh bobot.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot Awal</th>
                        <th>Bobot Normalisasi (Wj)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($k as $id_k => $krit){ ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= $krit['kode'] ?></span></td>
                    <td><?= $krit['nama'] ?></td>
                    <td><?= $krit['bobot'] ?></td>
                    <td><?= round($w[$id_k], 4) ?></td>
                </tr>
                <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total Bobot:</th>
                        <th><?= $total_bobot_awal ?></th>
                        <th>1</th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="mt-3 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBobotSmart">
                <i class="fas fa-info-circle me-1"></i> Lihat Penjelasan Normalisasi Bobot
            </button>
        </div>
        <div class="collapse mt-3" id="collapseBobotSmart">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($k as $id_k => $krit){ 
                        $rumus = "{$krit['bobot']} / $total_bobot_awal";
                        echo "<div><i class='fas fa-caret-right text-success'></i> <b>{$krit['kode']}</b> : $rumus = <b>" . round($w[$id_k], 4) . "</b></div>";
                    } ?>
                </div>
            </div>
        </div>
    </div>

<?php
// hitung utility (u_ij)
$u = [];
foreach($data as $id_alt => $krit){
    foreach($k as $id_k => $krt){
        $nilai = $krit[$id_k] ?? 0;
        $cmax = $max[$id_k];
        $cmin = $min[$id_k];
        if ($cmax == $cmin) {
            $u[$id_alt][$id_k] = 0;
        } else {
            if ($krt['tipe'] == 'benefit') {
                $u[$id_alt][$id_k] = ($nilai - $cmin) / ($cmax - $cmin);
            } else {
                $u[$id_alt][$id_k] = ($cmax - $nilai) / ($cmax - $cmin);
            }
        }
    }
}
?>

    <div class="card p-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-percentage"></i> Nilai Utility (U)</h5>
        <p class="text-muted small">
            Tahap ini mengubah nilai menjadi skala 0 hingga 1. <br>
            • Benefit: <code>(Nilai - Min) / (Max - Min)</code><br>
            • Cost: <code>(Max - Nilai) / (Max - Min)</code>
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
                <?php foreach($u as $id_alt => $krit){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                ?>
                <tr>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <?php foreach($k as $id_k => $krt){ ?>
                        <td><?= round($krit[$id_k], 4) ?></td>
                    <?php } ?>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUtility">
                <i class="fas fa-square-root-alt me-1"></i> Lihat Penjabaran Rumus Utility
            </button>
        </div>
        <div class="collapse mt-3" id="collapseUtility">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($data as $id_alt => $krit){ 
                        $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                        echo "<strong class='text-dark mt-2 d-block'>Alternatif: {$nama['nama_produk']}</strong>";
                        
                        foreach($k as $id_k => $krt){
                            $nilai = $krit[$id_k] ?? 0;
                            $cmax = $max[$id_k];
                            $cmin = $min[$id_k];
                            $selisih = $cmax - $cmin;

                            if ($selisih == 0) {
                                $rumus_u = "Max dan Min sama ($cmax), Utility = 0";
                            } else {
                                if($krt['tipe'] == 'benefit'){
                                    $rumus_u = "($nilai - $cmin) / ($cmax - $cmin)";
                                } else {
                                    $rumus_u = "($cmax - $nilai) / ($cmax - $cmin)";
                                }
                            }
                            echo "<div><i class='fas fa-caret-right text-success'></i> {$krt['kode']} ({$krt['tipe']}) : $rumus_u = <b>" . round($u[$id_alt][$id_k], 4) . "</b></div>";
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>

<?php
// hitung hasil akhir
$hasil = [];
foreach($u as $id_alt => $krit){
    $total = 0;
    foreach($k as $id_k => $krt){
        $total += $krit[$id_k] * $w[$id_k];
    }
    $hasil[$id_alt] = $total;
}
?>

    <div class="card p-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-trophy"></i> Nilai Akhir (Hasil SMART)</h5>
        <p class="text-muted small">Tahap akhir adalah mengalikan setiap nilai Utility kriteria dengan bobot normalisasi (Wj), lalu menjumlahkannya.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Nilai Akhir (Ui)</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                arsort($hasil); // urutkan dari terbesar ke terkecil
                $rank = 1;
                $top_product = '';
                foreach($hasil as $id_alt => $nilai_akhir){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                    if($rank == 1) $top_product = $nama['nama_produk'];
                ?>
                <tr <?= $rank == 1 ? "class='table-warning'" : "" ?>>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <td class="fw-bold text-success" style="font-size: 1.1rem;"><?= round($nilai_akhir, 4) ?> <span class="badge bg-primary ms-2">Rank <?= $rank++ ?></span></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 mb-4 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHasilSmart">
                <i class="fas fa-info-circle me-1"></i> Lihat Penjabaran Rumus Nilai Akhir
            </button>
        </div>
        <div class="collapse mb-4" id="collapseHasilSmart">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($hasil as $id_alt => $nilai_akhir){ 
                        $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                        
                        $rumus_akhir = [];
                        foreach($k as $id_k => $krt){
                            $u_val = round($u[$id_alt][$id_k], 4);
                            $w_val = round($w[$id_k], 4);
                            $rumus_akhir[] = "($u_val &times; $w_val)";
                        }
                        echo "<div><i class='fas fa-caret-right text-success'></i> <b>{$nama['nama_produk']}</b> : " . implode(" + ", $rumus_akhir) . " = <b>" . round($nilai_akhir, 4) . "</b></div>";
                    } ?>
                </div>
            </div>
        </div>

        <?php if($top_product != ''): ?>
        <div class="alert" style="background-color: #e6eedc; color: #556b2f; border: 1px solid #8A9A5B;">
            <h5 class="alert-heading fw-bold"><i class="fas fa-lightbulb"></i> Kesimpulan Perhitungan SMART</h5>
            <p class="mb-0">
                Berdasarkan hasil perhitungan menggunakan metode <strong>SMART</strong>, 
                produk <strong><?= $top_product ?></strong> mendapatkan nilai akhir tertinggi. 
                Metode SMART mengubah rentang nilai menjadi skala 0-1 (utility) secara linear, sehingga produk dengan keseimbangan fitur yang baik biasanya berada di urutan atas.
            </p>
        </div>
        <?php endif; ?>

        <div class="mt-2 text-center">
            <a href="hasil.php" class="btn btn-primary main-btn rounded-pill px-4 py-2">
                Bandingkan Hasil dengan Metode Lain <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
