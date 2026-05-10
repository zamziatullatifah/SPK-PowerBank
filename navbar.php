<?php 
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['status_login']) || $_SESSION['status_login'] !== true){
    header("Location: /spk_saw_powerbank/login.php");
    exit;
}

$base = "/spk_saw_powerbank/";
$current = basename($_SERVER['REQUEST_URI']);
// remove query string if exists
$current = explode('?', $current)[0];
?>

<!-- SIDEBAR -->
<div class="sidebar">
    
    <div class="sidebar-profile">
        <div class="icon-wrapper">
            <i class="fas fa-user-tie"></i>
        </div>
        <h5><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></h5>
        <small><?= htmlspecialchars($_SESSION['admin_user'] ?? 'admin') ?></small>
    </div>

    <a href="<?= $base ?>index.php" 
       class="btn w-100 <?= ($current == 'index.php' || $current == '') ? 'btn-primary' : '' ?>">
       <i class="fas fa-home"></i> Dashboard
    </a>

    <a href="<?= $base ?>pages/alternatif.php" 
       class="btn w-100 <?= ($current == 'alternatif.php' || $current == 'tambah.php' || $current == 'edit.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-box"></i> Data Alternatif
    </a>

    <a href="<?= $base ?>pages/kriteria.php" 
       class="btn w-100 <?= ($current == 'kriteria.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-list-ul"></i> Kriteria & Bobot
    </a>

    <a href="<?= $base ?>pages/perhitungan.php" 
       class="btn w-100 <?= ($current == 'perhitungan.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-calculator"></i> Perhitungan SAW
    </a>

    <a href="<?= $base ?>pages/perhitungan_wp.php" 
       class="btn w-100 <?= ($current == 'perhitungan_wp.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-calculator"></i> Perhitungan WP
    </a>

    <a href="<?= $base ?>pages/perhitungan_smart.php" 
       class="btn w-100 <?= ($current == 'perhitungan_smart.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-calculator"></i> Perhitungan SMART
    </a>

    <a href="<?= $base ?>pages/hasil.php" 
       class="btn w-100 <?= ($current == 'hasil.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-trophy"></i> Hasil Akhir
    </a>

    <hr>
    
    <a href="<?= $base ?>pages/profil.php" class="btn w-100 <?= ($current == 'profil.php') ? 'btn-primary' : '' ?>">
       <i class="fas fa-user-cog"></i> Profil Akun
    </a>

    <a href="<?= $base ?>logout.php" class="btn w-100 text-danger" onclick="return confirm('Yakin ingin keluar?')">
       <i class="fas fa-sign-out-alt"></i> Logout
    </a>

</div>

<!-- OVERLAY FOR MOBILE -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add toggle button to topbar if not exists
    const topbar = document.querySelector('.topbar');
    if(topbar) {
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'mobile-toggle';
        toggleBtn.innerHTML = '<i class="fas fa-bars"></i> Menu';
        toggleBtn.onclick = function() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        };
        topbar.prepend(toggleBtn);
    }

    // Close sidebar when clicking overlay
    document.getElementById('sidebarOverlay').onclick = function() {
        document.querySelector('.sidebar').classList.remove('active');
        this.classList.remove('show');
    };
});
</script>