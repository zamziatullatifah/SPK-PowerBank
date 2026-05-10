<?php 
include '../config/koneksi.php'; 

$user_id = $_SESSION['admin_user'];

// Ambil data profil
$query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$user_id'");
$data = mysqli_fetch_assoc($query);

// Proses Update Profil
if(isset($_POST['update_profil'])){
    $nama_baru = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $password_baru = $_POST['password_baru'];
    
    if(!empty($password_baru)) {
        // Ganti nama dan password
        $password_hash = md5($password_baru);
        mysqli_query($conn, "UPDATE admin SET nama_lengkap='$nama_baru', password='$password_hash' WHERE username='$user_id'");
        $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Nama lengkap dan password berhasil diperbarui!</div>";
    } else {
        // Ganti nama saja
        mysqli_query($conn, "UPDATE admin SET nama_lengkap='$nama_baru' WHERE username='$user_id'");
        $msg = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Nama lengkap berhasil diperbarui!</div>";
    }

    // Update Session
    $_SESSION['admin_nama'] = $nama_baru;
    // Refresh data untuk tampilan
    $data['nama_lengkap'] = $nama_baru;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Admin - SPK SAW</title>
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
            <h4><i class="fas fa-user-cog me-2"></i> Profil Akun</h4>
            <small>Pengaturan nama dan kata sandi admin</small>
        </div>
    </div>

    <?php if(isset($msg)) echo $msg; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($data['username']) ?>" disabled>
                        <small class="text-muted">Username tidak dapat diubah.</small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($data['nama_lengkap']) ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Isi hanya jika ingin mengubah password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>

                    <button type="submit" name="update_profil" class="btn btn-primary main-btn w-100 rounded-pill">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

</body>
</html>
