<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Akhir - SPK Power Bank</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="content">

    <div class="topbar">
        <div class="topbar-title">
            <h4><i class="fas fa-trophy text-warning me-2"></i> Hasil Akhir Rekomendasi (Komparasi Metode)</h4>
            <small>Perbandingan peringkat produk Power Bank dari metode SAW, WP, dan SMART</small>
        </div>
    </div>

<?php
// AMBIL KRITERIA
$kriteria = mysqli_query($conn,"SELECT * FROM kriteria");
$k = [];
$total_bobot = 0;
while($row = mysqli_fetch_array($kriteria)){
    $k[$row['id']] = $row;
    $total_bobot += $row['bobot'];
}

// AMBIL ALTERNATIF & NILAI
$alternatif = mysqli_query($conn,"SELECT * FROM alternatif");
$data = [];
$nama_alt = [];
$foto_alt = [];
while($a = mysqli_fetch_array($alternatif)){
    $id_alt = $a['id'];
    $nama_alt[$id_alt] = $a['nama_produk'];
    $foto_alt[$id_alt] = $a['foto'];
    
    $nilai = mysqli_query($conn,"SELECT * FROM nilai WHERE id_alternatif='$id_alt'");
    while($n = mysqli_fetch_array($nilai)){
        $data[$id_alt][$n['id_kriteria']] = $n['nilai'];
    }
}

if(empty($data)){
    echo "<div class='alert alert-warning'>Belum ada data yang dihitung. <a href='tambah.php'>Tambah data</a></div>";
    echo "</div></body></html>";
    exit;
}

// CARI MIN & MAX
$max=[]; $min=[];
foreach($data as $krit){
    foreach($krit as $id_k => $nilai){
        $max[$id_k] = isset($max[$id_k]) ? max($max[$id_k], $nilai) : $nilai;
        $min[$id_k] = isset($min[$id_k]) ? min($min[$id_k], $nilai) : $nilai;
    }
}

// ================= PERHITUNGAN SAW =================
$normal_saw = [];
foreach($data as $id_alt => $krit){
    foreach($krit as $id_k => $nilai){
        if($k[$id_k]['tipe'] == 'benefit'){
            $normal_saw[$id_alt][$id_k] = $nilai / $max[$id_k];
        } else {
            $normal_saw[$id_alt][$id_k] = $min[$id_k] / $nilai;
        }
    }
}
$hasil_saw = [];
foreach($normal_saw as $id_alt => $krit){
    $total = 0;
    foreach($krit as $id_k => $nilai){
        $total += $nilai * $k[$id_k]['bobot'];
    }
    $hasil_saw[$id_alt] = $total;
}
arsort($hasil_saw);
$rank_saw = [];
$r = 1;
foreach($hasil_saw as $id_alt => $val){
    $rank_saw[$id_alt] = $r++;
}


// ================= PERHITUNGAN WP =================
$w_wp = [];
foreach($k as $id_k => $krt) {
    $norm_bobot = $krt['bobot'] / $total_bobot;
    $w_wp[$id_k] = ($krt['tipe'] == 'benefit') ? $norm_bobot : -$norm_bobot;
}
$s_wp = [];
$total_s_wp = 0;
foreach($data as $id_alt => $krit){
    $s_i = 1;
    foreach($k as $id_k => $krt){
        $nilai = max(($krit[$id_k] ?? 0), 0.0001);
        $s_i *= pow($nilai, $w_wp[$id_k]);
    }
    $s_wp[$id_alt] = $s_i;
    $total_s_wp += $s_i;
}
$hasil_wp = [];
foreach($s_wp as $id_alt => $s_i){
    $hasil_wp[$id_alt] = $s_i / $total_s_wp;
}
arsort($hasil_wp);
$rank_wp = [];
$r = 1;
foreach($hasil_wp as $id_alt => $val){
    $rank_wp[$id_alt] = $r++;
}


// ================= PERHITUNGAN SMART =================
$w_smart = [];
foreach($k as $id_k => $krt) {
    $w_smart[$id_k] = $krt['bobot'] / $total_bobot;
}
$u_smart = [];
foreach($data as $id_alt => $krit){
    foreach($k as $id_k => $krt){
        $nilai = $krit[$id_k] ?? 0;
        $cmax = $max[$id_k];
        $cmin = $min[$id_k];
        if ($cmax == $cmin) {
            $u_smart[$id_alt][$id_k] = 0;
        } else {
            if ($krt['tipe'] == 'benefit') {
                $u_smart[$id_alt][$id_k] = ($nilai - $cmin) / ($cmax - $cmin);
            } else {
                $u_smart[$id_alt][$id_k] = ($cmax - $nilai) / ($cmax - $cmin);
            }
        }
    }
}
$hasil_smart = [];
foreach($u_smart as $id_alt => $krit){
    $total = 0;
    foreach($k as $id_k => $krt){
        $total += $krit[$id_k] * $w_smart[$id_k];
    }
    $hasil_smart[$id_alt] = $total;
}
arsort($hasil_smart);
$rank_smart = [];
$r = 1;
foreach($hasil_smart as $id_alt => $val){
    $rank_smart[$id_alt] = $r++;
}


// ================= REKAP DAN KESIMPULAN =================
$rekap = [];
$win_count = [];
foreach($nama_alt as $id_alt => $nama){
    $rs = $rank_saw[$id_alt];
    $rw = $rank_wp[$id_alt];
    $rm = $rank_smart[$id_alt];
    
    // hitung rata-rata rank untuk fallback sorting
    $avg_rank = ($rs + $rw + $rm) / 3;
    
    $rekap[$id_alt] = [
        'nama' => $nama,
        'foto' => $foto_alt[$id_alt],
        'saw_val' => $hasil_saw[$id_alt],
        'saw_rank' => $rs,
        'wp_val' => $hasil_wp[$id_alt],
        'wp_rank' => $rw,
        'smart_val' => $hasil_smart[$id_alt],
        'smart_rank' => $rm,
        'avg_rank' => $avg_rank
    ];

    if(!isset($win_count[$id_alt])) $win_count[$id_alt] = 0;
    if($rs == 1) $win_count[$id_alt]++;
    if($rw == 1) $win_count[$id_alt]++;
    if($rm == 1) $win_count[$id_alt]++;
}

// Urutkan rekap berdasarkan rata-rata rank terendah (terbaik)
usort($rekap, function($a, $b) {
    return $a['avg_rank'] <=> $b['avg_rank'];
});

// Cari produk pemenang dominan (Rank 1 terbanyak)
arsort($win_count);
$winner_id = array_key_first($win_count);
$max_wins = $win_count[$winner_id];

if($max_wins == 0) {
    // jika ada skenario langka rank 1 dibagi sama rata dan tidak ada yg > 1, ambil avg terbaik (index 0)
    $winner_name = $rekap[0]['nama'];
    $winner_wins = 0;
} else {
    $winner_name = $nama_alt[$winner_id];
    $winner_wins = $max_wins;
}
?>

    <div class="card p-4">
        <h5 class="mb-3" style="color: #8A9A5B;"><i class="fas fa-list-ol"></i> Perbandingan Ranking antar Metode</h5>
        <p class="text-muted small">Tabel ini menampilkan nilai akhir dan peringkat (rank) dari masing-masing alternatif berdasarkan tiga metode pengambilan keputusan yang berbeda. Urutan tabel didasarkan pada rata-rata peringkat terbaik (terendah).</p>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th rowspan="2" class="align-middle" width="5%">Rata-rata Rank</th>
                        <th rowspan="2" class="align-middle" width="10%">Foto</th>
                        <th rowspan="2" class="align-middle text-start" width="25%">Nama Power Bank</th>
                        <th colspan="2" class="table-primary">Metode SAW</th>
                        <th colspan="2" class="table-success">Metode WP</th>
                        <th colspan="2" class="table-info">Metode SMART</th>
                    </tr>
                    <tr>
                        <th class="table-primary">Nilai</th>
                        <th class="table-primary">Rank</th>
                        <th class="table-success">Nilai</th>
                        <th class="table-success">Rank</th>
                        <th class="table-info">Nilai</th>
                        <th class="table-info">Rank</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                $urutan = 1;
                foreach($rekap as $row){ 
                ?>
                    <tr <?= $urutan == 1 ? "class='table-warning'" : "" ?>>
                        <td class="fw-bold fs-5">
                            <?php if($urutan == 1): ?>
                                <i class="fas fa-medal text-warning"></i>
                            <?php else: ?>
                                <?= round($row['avg_rank'], 1) ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(!empty($row['foto'])): ?>
                                <img src="../assets/img/produk/<?= htmlspecialchars($row['foto']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>" style="max-width: 60px; border-radius: 8px;">
                            <?php else: ?>
                                <span class="text-muted small"><i>Kosong</i></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-start fw-bold"><?= $row['nama'] ?></td>
                        
                        <!-- SAW -->
                        <td><?= round($row['saw_val'], 4) ?></td>
                        <td>
                            <?php if($row['saw_rank'] == 1): ?>
                                <span class="badge bg-success shadow-sm">Rank 1</span>
                            <?php else: ?>
                                <?= $row['saw_rank'] ?>
                            <?php endif; ?>
                        </td>

                        <!-- WP -->
                        <td><?= round($row['wp_val'], 4) ?></td>
                        <td>
                            <?php if($row['wp_rank'] == 1): ?>
                                <span class="badge bg-success shadow-sm">Rank 1</span>
                            <?php else: ?>
                                <?= $row['wp_rank'] ?>
                            <?php endif; ?>
                        </td>

                        <!-- SMART -->
                        <td><?= round($row['smart_val'], 4) ?></td>
                        <td>
                            <?php if($row['smart_rank'] == 1): ?>
                                <span class="badge bg-success shadow-sm">Rank 1</span>
                            <?php else: ?>
                                <?= $row['smart_rank'] ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php $urutan++; } ?>
                </tbody>
            </table>
        </div>

        <div class="alert mt-4" style="background-color: #e6eedc; color: #556b2f; border: 1px solid #8A9A5B;">
            <h5 class="alert-heading fw-bold"><i class="fas fa-lightbulb"></i> Kesimpulan Akhir Rekomendasi</h5>
            <p class="mb-3" style="line-height: 1.8;">
                Berdasarkan komparasi dari tiga metode yang digunakan (SAW, WP, SMART):
                <br><br>
                Produk <strong><?= $winner_name ?></strong> merupakan alternatif yang <strong>paling direkomendasikan</strong>.
                <?php if($winner_wins > 0): ?>
                    Hal ini dibuktikan dengan konsistensi produk tersebut berhasil menduduki <b>Peringkat 1 pada <?= $winner_wins ?> metode pengujian yang berbeda</b>. 
                <?php else: ?>
                    Hal ini dibuktikan dengan produk tersebut memiliki rata-rata peringkat terbaik di antara semua metode.
                <?php endif; ?>
            </p>
            <hr>
            <h6 class="fw-bold"><i class="fas fa-question-circle"></i> Mengapa hasil akhir setiap metode bisa berbeda?</h6>
            <p class="small mb-0" style="line-height: 1.6; text-align: justify;">
                Perbedaan hasil ranking antar metode SPK (Decision Support System) adalah hal yang wajar karena masing-masing memiliki logika matematis yang berbeda dalam memproses data:
                <br><br>
                1. <b>Metode SAW (Simple Additive Weighting):</b> Menggunakan <i>Linear Normalization</i>. Nilai setiap kriteria dibandingkan langsung dengan nilai tertinggi (benefit) atau terendah (cost) secara proporsional. Metode ini sangat dipengaruhi oleh nilai pencilan (outlier) karena skalanya linear.
                <br>
                2. <b>Metode WP (Weighted Product):</b> Menggunakan teknik <i>Multiplicative</i> atau pemangkatan bobot. Metode ini cenderung lebih "adil" dalam menyeimbangkan kriteria, karena kenaikan kecil pada kriteria berbobot besar akan sangat berpengaruh. Sifatnya yang non-linear membuat perbedaan antar alternatif seringkali lebih kontras dibanding SAW.
                <br>
                3. <b>Metode SMART (Simple Multi-Attribute Rating Technique):</b> Menggunakan konsep <i>Utility Value</i>. Skala nilai digeser ke rentang 0-1 berdasarkan nilai minimum dan maksimum global di setiap kriteria. Hal ini membuat perbedaan antar alternatif terlihat sangat menonjol meskipun selisih nilai aslinya sangat tipis.
                <br><br>
                Dengan menggabungkan ketiga metode ini, sistem memberikan hasil yang lebih <b>objektif dan valid</b> karena mengambil keputusan berdasarkan berbagai sudut pandang matematis.
            </p>
            <hr>
            <h6 class="fw-bold"><i class="fas fa-check-double"></i> Mengapa produk ini yang terpilih sebagai Juara 1?</h6>
            <p class="small mb-3" style="line-height: 1.6; text-align: justify;">
                Produk di atas terpilih sebagai rekomendasi utama karena menggunakan pendekatan <b>Konsensus Dominan (Peringkat Terbanyak)</b>. Artinya, jika sebuah produk mampu menduduki peringkat #1 di lebih dari satu metode, maka produk tersebut dianggap paling stabil dan handal sebagai pilihan terbaik secara objektif.
            </p>

            <h6 class="fw-bold"><i class="fas fa-star"></i> Metode mana yang paling cocok untuk pemilihan Power Bank?</h6>
            <p class="small mb-0" style="line-height: 1.6; text-align: justify;">
                Untuk kasus Power Bank yang memiliki satuan kriteria beragam (mAh, Rupiah, Gram, Watt), metode <b>SMART</b> dan <b>WP</b> seringkali lebih unggul dari SAW:
                <br><br>
                - <b>Metode SMART:</b> Sangat cocok karena menggunakan <i>Utility Mapping</i>. Ini bisa menyeimbangkan perbedaan unit (misal: harga jutaan vs port cuma 1-2) ke dalam skala 0-1 yang adil.
                <br>
                - <b>Metode WP:</b> Sangat baik jika Anda ingin menghindari produk yang memiliki satu kriteria sangat buruk, karena sistem perkaliannya akan langsung menjatuhkan skor akhir produk tersebut secara drastis.
                <br><br>
                <b>Kesimpulan:</b> Penggunaan <b>SMART</b> memberikan hasil yang paling kontras dan akurat untuk membedakan spesifikasi teknis, namun hasil akhir sistem ini adalah yang paling terpercaya karena merupakan <b>gabungan (rekap)</b> dari ketiga metode tersebut.
            </p>

        </div>

    </div>
</div>

</body>
</html>
