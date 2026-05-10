<?php include 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SPK SAW</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS SENDIRI -->
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-title">
            <h4>Dashboard Utama</h4>
            <small><i class="far fa-calendar-alt"></i> <?= date('d F Y') ?></small>
        </div>
    </div>

    <!-- CARD DASHBOARD -->
    <div class="row">

        <!-- TOTAL ALTERNATIF -->
        <div class="col-md-4 mb-4">
            <div class="card p-4 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <h6 class="text-muted mb-1">Total Alternatif</h6>
                    <h2 class="mb-0 fw-bold" style="color: #556b2f;">
                        <?php 
                        $jml = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM alternatif"));
                        echo $jml;
                        ?>
                    </h2>
                </div>
                <div class="card-icon card-icon-1">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
        </div>

        <!-- TOTAL KRITERIA -->
        <div class="col-md-4 mb-4">
            <div class="card p-4 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <h6 class="text-muted mb-1">Total Kriteria</h6>
                    <h2 class="mb-0 fw-bold" style="color: #556b2f;">
                        <?php 
                        $jml = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM kriteria"));
                        echo $jml;
                        ?>
                    </h2>
                </div>
                <div class="card-icon card-icon-2">
                    <i class="fas fa-list-check"></i>
                </div>
            </div>
        </div>

        <!-- STATUS -->
        <div class="col-md-4 mb-4">
            <div class="card p-4 d-flex flex-row align-items-center justify-content-between h-100">
                <div>
                    <h6 class="text-muted mb-1">Metode Digunakan</h6>
                    <h4 class="mb-0 fw-bold" style="color: #556b2f;">SAW, WP & SMART</h4>
                </div>
                <div class="card-icon card-icon-3">
                    <i class="fas fa-calculator"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <!-- DESKRIPSI -->
            <div class="card p-4 h-100">
                <h5 style="color: #8A9A5B;"><i class="fas fa-info-circle me-2"></i> Tentang Sistem</h5>
                <hr style="border-color: #eee;">
                <p class="text-muted" style="line-height: 1.8;">
                    Sistem Pendukung Keputusan (SPK) ini menggunakan tiga metode yaitu 
                    <b>Simple Additive Weighting (SAW)</b>, <b>Weighted Product (WP)</b>, dan 
                    <b>Simple Multi Attribute Rating Technique (SMART)</b> untuk membantu 
                    memilih Power Bank Mini terbaik berdasarkan beberapa kriteria seperti 
                    kecepatan charging, berat, kapasitas, harga, dan jumlah port.
                </p>
                <p class="text-muted" style="line-height: 1.8;">
                    <strong>Alasan Pembuatan:</strong> Sistem ini dibuat tidak hanya untuk memberikan 
                    rekomendasi terbaik, tetapi juga untuk <b>membandingkan hasil perhitungan dari 
                    ketiga metode (SAW, WP, dan SMART)</b>. Dengan adanya perbandingan ini, pengguna 
                    dapat mengetahui perbedaan hasil ranking dari setiap metode serta memahami metode 
                    mana yang paling sesuai dalam pengambilan keputusan berdasarkan karakteristik data yang digunakan.
                </p>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <!-- CARA KERJA & KRITERIA -->
            <div class="card p-4 h-100">
                <h5 style="color: #8A9A5B;"><i class="fas fa-cogs me-2"></i> Kriteria & Cara Kerja Metode</h5>
                <hr style="border-color: #eee;">
                <div class="row mb-3">
                    <div class="col-6">
                        <ul class="text-muted mb-0" style="padding-left: 20px; line-height: 1.8;">
                            <li><b>C1:</b> Kecepatan Charging <span class="badge bg-success ms-1">Benefit</span></li>
                            <li><b>C2:</b> Berat <span class="badge bg-danger ms-1">Cost</span></li>
                            <li><b>C3:</b> Kapasitas <span class="badge bg-success ms-1">Benefit</span></li>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="text-muted mb-0" style="padding-left: 20px; line-height: 1.8;">
                            <li><b>C4:</b> Harga <span class="badge bg-danger ms-1">Cost</span></li>
                            <li><b>C5:</b> Jumlah Port <span class="badge bg-success ms-1">Benefit</span></li>
                        </ul>
                    </div>
                </div>
                
                <div class="mt-2 p-3 rounded" style="background-color: #f8f9fa; border-left: 4px solid #8A9A5B;">
                    <strong>Langkah Cara Kerja:</strong>
                    <ol class="text-muted mb-0 ps-3 mt-1" style="font-size: 0.95rem;">
                        <li><b>Menentukan Kriteria dan Bobot Preferensi</b> untuk setiap metode.</li>
                        <li><b>Menginput nilai alternatif</b> (data Power Bank).</li>
                        <li><b>Perhitungan Metode SAW:</b>
                            <ul>
                                <li>Melakukan normalisasi matriks (benefit & cost)</li>
                                <li>Menghitung nilai preferensi dengan penjumlahan terbobot</li>
                            </ul>
                        </li>
                        <li><b>Perhitungan Metode WP:</b>
                            <ul>
                                <li>Mengalikan nilai setiap kriteria dengan bobot sebagai pangkat</li>
                                <li>Menghasilkan nilai preferensi berbasis perkalian</li>
                            </ul>
                        </li>
                        <li><b>Perhitungan Metode SMART:</b>
                            <ul>
                                <li>Melakukan normalisasi utilitas</li>
                                <li>Menghitung nilai akhir berdasarkan bobot dan utilitas</li>
                            </ul>
                        </li>

    <li><b>Membandingkan hasil ranking</b> dari ketiga metode untuk menentukan alternatif terbaik.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="text-center mt-4 mb-3" style="color: #999;">
        <small>© <?= date('Y') ?> Zamziatul Latifah - 231011403234</small>
    </div>

</div>

</body>
</html>