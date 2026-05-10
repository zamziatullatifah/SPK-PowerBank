<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php'; 
?>

<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perhitungan WP</title>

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
            <h4><i class="fas fa-calculator me-2"></i> Perhitungan Metode WP (Weighted Product)</h4>
            <small>Detail langkah perhitungan metode Weighted Product</small>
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

// normalisasi bobot WP
$w = [];
foreach($k as $id_k => $krt) {
    $norm_bobot = $krt['bobot'] / $total_bobot_awal;
    // Jika cost, pangkat negatif
    $w[$id_k] = ($krt['tipe'] == 'benefit') ? $norm_bobot : -$norm_bobot;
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
        <h5 style="color: #8A9A5B;"><i class="fas fa-balance-scale"></i> Perbaikan Bobot Kriteria (W)</h5>
        <p class="text-muted small">Tahap pertama dalam WP adalah normalisasi bobot awal sehingga total bobot (sigma W) bernilai 1. Selain itu, kriteria tipe <b>Benefit</b> diberi pangkat positif, sedangkan kriteria tipe <b>Cost</b> diberi pangkat negatif.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot Awal</th>
                        <th>Tipe</th>
                        <th>Bobot WP (W)</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($k as $id_k => $krit){ ?>
                <tr>
                    <td><span class="badge bg-secondary"><?= $krit['kode'] ?></span></td>
                    <td><?= $krit['nama'] ?></td>
                    <td><?= $krit['bobot'] ?></td>
                    <td>
                        <?php if($krit['tipe']=='benefit'): ?>
                            <span class="badge bg-success">Benefit</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Cost</span>
                        <?php endif; ?>
                    </td>
                    <td><?= round($w[$id_k], 4) ?></td>
                </tr>
                <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-end">Total Bobot Awal:</th>
                        <th colspan="3"><?= $total_bobot_awal ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <!-- TOMBOL LIHAT PENJABARAN -->
        <div class="mt-3 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBobot">
                <i class="fas fa-info-circle me-1"></i> Lihat Penjelasan Normalisasi Bobot
            </button>
        </div>
        <div class="collapse mt-3" id="collapseBobot">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($k as $id_k => $krit){ 
                        $rumus = "{$krit['bobot']} / $total_bobot_awal";
                        $hasil_norm = round(abs($w[$id_k]), 4);
                        $tanda = ($krit['tipe'] == 'cost') ? "(-) karena Cost" : "(+) karena Benefit";
                        echo "<div><i class='fas fa-caret-right text-success'></i> <b>{$krit['kode']}</b> : $rumus = <b>$hasil_norm</b> &rarr; menjadi <b>" . round($w[$id_k], 4) . " $tanda</b></div>";
                    } ?>
                </div>
            </div>
        </div>
    </div>

<?php
// hitung vektor S
$s = [];
$total_s = 0;
foreach($data as $id_alt => $krit){
    $s_i = 1;
    foreach($k as $id_k => $krt){
        $nilai = $krit[$id_k] ?? 0;
        $nilai = max($nilai, 0.0001); // hindari 0
        $s_i *= pow($nilai, $w[$id_k]);
    }
    $s[$id_alt] = $s_i;
    $total_s += $s_i;
}
?>

    <div class="card p-4 mb-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-superscript"></i> Menentukan Vektor S</h5>
        <p class="text-muted small">Vektor S dihitung dengan cara mengalikan seluruh nilai kriteria pada masing-masing alternatif, yang mana setiap nilai kriteria tersebut telah dipangkatkan dengan bobot kriteria (W) miliknya.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Nilai Vektor S</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach($s as $id_alt => $s_i){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                ?>
                <tr>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <td><?= round($s_i, 4) ?></td>
                </tr>
                <?php } ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="text-end">Total S (Sigma S) :</th>
                        <th><?= round($total_s, 4) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- TOMBOL LIHAT PENJABARAN -->
        <div class="mt-3 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseS">
                <i class="fas fa-square-root-alt me-1"></i> Lihat Penjabaran Rumus Vektor S
            </button>
        </div>
        <div class="collapse mt-3" id="collapseS">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($data as $id_alt => $krit){ 
                        $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                        echo "<strong class='text-dark mt-2 d-block'>Alternatif: {$nama['nama_produk']}</strong>";
                        
                        $rumus_s = [];
                        foreach($k as $id_k => $krt){
                            $nilai = $krit[$id_k] ?? 0;
                            $pangkat = round($w[$id_k], 4);
                            $rumus_s[] = "($nilai<sup>$pangkat</sup>)";
                        }
                        echo "<div><i class='fas fa-caret-right text-success'></i> S = " . implode(" &times; ", $rumus_s) . " = <b>" . round($s[$id_alt], 4) . "</b></div>";
                    } ?>
                </div>
            </div>
        </div>
    </div>

<?php
// hitung vektor V
$v = [];
foreach($s as $id_alt => $s_i){
    $v[$id_alt] = $s_i / $total_s;
}
?>

    <div class="card p-4">
        <h5 style="color: #8A9A5B;"><i class="fas fa-trophy"></i> Menentukan Vektor V (Hasil Akhir WP)</h5>
        <p class="text-muted small">Vektor V merupakan preferensi relatif (hasil akhir). Didapat dengan membagi nilai Vektor S dari setiap alternatif dengan Total S dari seluruh alternatif.</p>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Alternatif</th>
                        <th>Nilai Vektor V</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                arsort($v); // urutkan dari terbesar ke terkecil
                $rank = 1;
                $top_product = '';
                foreach($v as $id_alt => $v_i){ 
                    $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                    if($rank == 1) $top_product = $nama['nama_produk'];
                ?>
                <tr <?= $rank == 1 ? "class='table-warning'" : "" ?>>
                    <td class="fw-bold"><?= $nama['nama_produk'] ?></td>
                    <td class="fw-bold text-success" style="font-size: 1.1rem;"><?= round($v_i, 4) ?> <span class="badge bg-primary ms-2">Rank <?= $rank++ ?></span></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- TOMBOL LIHAT PENJABARAN -->
        <div class="mt-3 mb-4 text-center">
            <button class="btn btn-outline-secondary btn-sm rounded-pill" type="button" data-bs-toggle="collapse" data-bs-target="#collapseV">
                <i class="fas fa-info-circle me-1"></i> Lihat Penjabaran Rumus Vektor V
            </button>
        </div>
        <div class="collapse mb-4" id="collapseV">
            <div class="card card-body" style="background-color: #F8FAF6; border: 1px solid #8A9A5B;">
                <div class="small text-muted" style="line-height: 1.8;">
                    <?php foreach($v as $id_alt => $v_i){ 
                        $nama = mysqli_fetch_assoc(mysqli_query($conn,"SELECT nama_produk FROM alternatif WHERE id='$id_alt'"));
                        $s_val = round($s[$id_alt], 4);
                        $tot_s_val = round($total_s, 4);
                        echo "<div><i class='fas fa-caret-right text-success'></i> <b>{$nama['nama_produk']}</b> : $s_val / $tot_s_val = <b>" . round($v_i, 4) . "</b></div>";
                    } ?>
                </div>
            </div>
        </div>

        <?php if($top_product != ''): ?>
        <div class="alert" style="background-color: #e6eedc; color: #556b2f; border: 1px solid #8A9A5B;">
            <h5 class="alert-heading fw-bold"><i class="fas fa-lightbulb"></i> Kesimpulan Perhitungan WP</h5>
            <p class="mb-0">
                Berdasarkan hasil perhitungan menggunakan metode <strong>Weighted Product (WP)</strong>, 
                produk <strong><?= $top_product ?></strong> mendapatkan nilai Vektor V tertinggi. 
                Metode WP ini mengalikan nilai kriteria yang dipangkatkan dengan bobot, sehingga produk dengan spesifikasi kuat di kriteria berbobot tinggi akan sangat mendominasi.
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
