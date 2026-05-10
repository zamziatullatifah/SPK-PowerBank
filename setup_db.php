<?php
include 'config/koneksi.php';

// Buat tabel admin
$sql = "CREATE TABLE IF NOT EXISTS admin (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
)";
if (mysqli_query($conn, $sql)) {
    echo "Tabel admin berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel: " . mysqli_error($conn) . "<br>";
}

// Cek apakah admin sudah ada
$cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='zamziatul'");
if (mysqli_num_rows($cek) == 0) {
    // Insert default admin
    $password = md5('zamziatul123'); // menggunakan md5 untuk sederhana
    $insert = "INSERT INTO admin (username, password, nama_lengkap) VALUES ('zamziatul', '$password', 'Zamziatul Latifah')";
    if (mysqli_query($conn, $insert)) {
        echo "Admin zamziatul berhasil ditambahkan.<br>";
    } else {
        echo "Error insert admin: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "Admin zamziatul sudah ada.<br>";
}
?>
