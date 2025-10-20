<?php
include("config.php");

if (isset($_GET['id'])) {
    
    // Ambil id dari query string
    $id = $_GET['id'];
    
    // Buat query hapus
    $sql = "DELETE FROM siswa WHERE id=$id";
    $query = mysqli_query($db, $sql);
    
    // Apakah query hapus berhasil?
    if ($query) {
        header('Location: list-siswa.php?status=hapus_sukses');
    } else {
        die("Gagal menghapus...");
    }
    
} else {
    die("Akses dilarang...");
}
?>