<?php 
include '../config/koneksi.php'; 

// Proses Update Bobot
if(isset($_POST['update_bobot'])){
    $total_bobot = 0;
    foreach($_POST['bobot'] as $id => $val){
        $total_bobot += floatval($val);
    }
    
    // Toleransi kecil untuk floating point (misal 0.9999)
    if(abs($total_bobot - 1.0) > 0.01){
        $msg = "<div class='alert alert-danger'><i class='fas fa-exclamation-triangle'></i> Gagal! Total seluruh bobot harus pas <b>1</b> (atau 100%). Total Anda saat ini: <b>" . round($total_bobot, 2) . "</b>.</div>";
    } else {
        foreach($_POST['bobot'] as $id => $val){
            $bobot = mysqli_real_escape_string($conn, $val);
            mysqli_query($conn, "UPDATE kriteria SET bobot='$bobot' WHERE id='$id'");
        }
        $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Bobot berhasil diupdate dan valid!</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kriteria & Bobot - SPK SAW</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
</head>
<body>

<?php include '../navbar.php'; ?>

<div class="content">
    <div class="topbar">
        <div class="topbar-title">
            <h4><i class="fas fa-list-ul me-2"></i> Kriteria & Bobot</h4>
            <small>Atur bobot preferensi untuk perhitungan SAW</small>
        </div>
    </div>

    <?php if(isset($msg)) echo $msg; ?>

    <div class="alert alert-info mb-4" style="background-color: #fcfcfc; border-left: 4px solid #8A9A5B; color: #556b2f; border-color: #8A9A5B;">
        <i class="fas fa-info-circle me-2"></i> <strong>Aturan Penting:</strong> Pastikan jika seluruh bobot kriteria dijumlahkan, hasilnya harus tepat <strong>1</strong> (Contoh: 0.2 + 0.2 + 0.2 + 0.2 + 0.2 = 1).
    </div>

    <div class="card p-4">
        <form method="POST" id="formBobot">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="10%">Kode</th>
                            <th width="40%">Nama Kriteria</th>
                            <th width="20%">Sifat (Tipe)</th>
                            <th width="30%">Bobot (Desimal)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $kriteria = mysqli_query($conn,"SELECT * FROM kriteria ORDER BY kode ASC");
                        while($k = mysqli_fetch_array($kriteria)){
                        ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= $k['kode'] ?></span></td>
                            <td class="fw-bold"><?= $k['nama'] ?></td>
                            <td>
                                <?php if($k['tipe'] == 'benefit'): ?>
                                    <span class="badge bg-success">Benefit</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cost</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="input-group input-group-sm w-75">
                                    <input type="number" step="0.01" min="0" max="1" name="bobot[<?= $k['id'] ?>]" class="form-control input-bobot" value="<?= $k['bobot'] ?>" required>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Penjumlahan Bobot:</td>
                            <td class="fw-bold">
                                <span id="totalBobotBadge" class="badge bg-success" style="font-size: 14px;">1</span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            
            <div class="mt-4 text-end">
                <button type="submit" name="update_bobot" class="btn btn-primary main-btn px-4" id="btnSimpan">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan Bobot
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const inputs = document.querySelectorAll('.input-bobot');
    const badge = document.getElementById('totalBobotBadge');
    const btnSimpan = document.getElementById('btnSimpan');

    function updateTotal() {
        let total = 0;
        inputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        
        let roundedTotal = Math.round(total * 100) / 100;
        badge.innerText = roundedTotal;

        if(roundedTotal !== 1) {
            badge.classList.remove('bg-success');
            badge.classList.add('bg-danger');
        } else {
            badge.classList.remove('bg-danger');
            badge.classList.add('bg-success');
        }
    }

    inputs.forEach(input => {
        input.addEventListener('input', updateTotal);
    });

    document.getElementById('formBobot').addEventListener('submit', function(e) {
        let total = 0;
        inputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        let roundedTotal = Math.round(total * 100) / 100;
        
        if(roundedTotal !== 1) {
            e.preventDefault();
            alert("Gagal menyimpan! Total bobot saat ini " + roundedTotal + ". Total seluruh bobot harus pas 1.");
        }
    });

    // Hitung saat load pertama kali
    updateTotal();
</script>

</body>
</html>
