<?php
include '../config/koneksi.php';

$id = $_GET['id'] ?? 0;

if($id > 0){
    // Hapus nilai terkait
    mysqli_query($conn, "DELETE FROM nilai WHERE id_alternatif='$id'");
    // Hapus alternatif
    mysqli_query($conn, "DELETE FROM alternatif WHERE id='$id'");
}

header("Location: alternatif.php");
exit;
?>
