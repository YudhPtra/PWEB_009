<?php
include("config.php");

// Cek apakah tombol daftar sudah diklik atau belum?
if (isset($_POST['daftar'])) {
    
    // Ambil data dari formulir
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jk = $_POST['jenis_kelamin'];
    $agama = $_POST['agama'];
    
    // Buat query
    $sql = "INSERT INTO siswa (nama, alamat, jenis_kelamin, agama) VALUES ('$nama', '$alamat', '$jk', '$agama')";
    $query = mysqli_query($db, $sql);
    
    // Apakah query simpan berhasil?
    if ($query) {
        // Kalau berhasil alihkan ke halaman index.php dengan status=sukses
        header('Location: index.php?status=sukses');
    } else {
        // Kalau gagal alihkan ke halaman index.php dengan status=gagal
        header('Location: index.php?status=gagal');
    }
    
} else {
    die("Akses dilarang...");
}
?>