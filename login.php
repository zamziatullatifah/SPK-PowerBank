<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/koneksi.php';

// Jika sudah login, langsung ke index
if(isset($_SESSION['status_login']) && $_SESSION['status_login'] == true){
    header("Location: index.php");
    exit;
}

$error = '';
if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if(mysqli_num_rows($cek) > 0){
        $data = mysqli_fetch_assoc($cek);
        $_SESSION['status_login'] = true;
        $_SESSION['admin_nama'] = $data['nama_lengkap'];
        $_SESSION['admin_user'] = $data['username'];
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK SAW</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- CSS -->
    <link rel="stylesheet" href="/spk_saw_powerbank/assets/css/style.css?v=<?= time() ?>">
    <style>
        body {
            background-color: #F5F5DC; /* Krem lembut */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background: #ffffff;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(138, 154, 91, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .btn-matcha {
            background-color: #8A9A5B;
            border-color: #8A9A5B;
            color: white;
            font-weight: bold;
        }
        .btn-matcha:hover {
            background-color: #6b7a45;
            border-color: #6b7a45;
            color: white;
        }
        .login-title {
            color: #8A9A5B;
            font-weight: 700;
        }
        .form-control:focus {
            border-color: #8A9A5B;
            box-shadow: 0 0 0 0.25rem rgba(138, 154, 91, 0.25);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="login-title"><i class="fas fa-leaf"></i> SIA SPK SAW</h3>
        <p class="text-muted">Login untuk mengelola sistem</p>
    </div>

    <?php if($error != ''): ?>
        <div class="alert alert-danger p-2 text-center" role="alert">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="mb-3">
            <label class="form-label text-muted fw-bold">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted fw-bold">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>
        </div>
        <button type="submit" name="login" class="btn btn-matcha w-100 rounded-pill mb-3">
            <i class="fas fa-sign-in-alt me-2"></i> LOGIN
        </button>
    </form>
</div>

</body>
</html>
