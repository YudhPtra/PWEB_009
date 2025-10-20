<?php
include("config.php");

// Kalau tidak ada id di query string
if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
}

// Ambil id dari query string
$id = $_GET['id'];

// Buat query untuk ambil data dari database
$sql = "SELECT * FROM siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

// Jika data yang di-edit tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Edit Siswa | SMK Coding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-center">Formulir Edit Siswa</h4>
                    </div>
                    <div class="card-body">
                        <form action="proses-edit.php" method="POST">
                            
                            <input type="hidden" name="id" value="<?php echo $siswa['id'] ?>" />
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama lengkap" value="<?php echo $siswa['nama'] ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo $siswa['alamat'] ?></textarea>
                            </div>
                            <fieldset class="mb-3">
                                <legend class="form-label fs-6">Jenis Kelamin</legend>
                                <?php $jk = $siswa['jenis_kelamin']; ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki-laki" value="Laki-laki" <?php echo ($jk == 'Laki-laki') ? "checked" : "" ?> required>
                                    <label class="form-check-label" for="laki-laki">Laki-laki</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan" <?php echo ($jk == 'Perempuan') ? "checked" : "" ?>>
                                    <label class="form-check-label" for="perempuan">Perempuan</label>
                                </div>
                            </fieldset>
                            <div class="mb-3">
                                <label for="agama" class="form-label">Agama</label>
                                <?php $agama = $siswa['agama']; ?>
                                <select class="form-select" id="agama" name="agama" required>
                                    <option <?php echo ($agama == 'Islam') ? "selected" : "" ?>>Islam</option>
                                    <option <?php echo ($agama == 'Kristen') ? "selected" : "" ?>>Kristen</option>
                                    <option <?php echo ($agama == 'Katolik') ? "selected" : "" ?>>Katolik</option>
                                    <option <?php echo ($agama == 'Hindu') ? "selected" : "" ?>>Hindu</option>
                                    <option <?php echo ($agama == 'Budha') ? "selected" : "" ?>>Budha</option>
                                    <option <?php echo ($agama == 'Lainnya') ? "selected" : "" ?>>Lainnya</option>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" name="simpan">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>