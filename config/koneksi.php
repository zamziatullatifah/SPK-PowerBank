<?php
if(session_status() === PHP_SESSION_NONE) {
    session_start();
}
$conn = mysqli_connect("localhost", "root", "", "spk_saw");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>