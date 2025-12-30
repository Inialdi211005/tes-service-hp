<?php
require_once 'Database.php';
require_once 'Reparasi.php';

if ($_POST) {
    $database = new Database();
    $model = new Reparasi($database->conn);
    if ($model->create($_POST['pelanggan'], $_POST['perangkat'], $_POST['kerusakan'], $_POST['biaya'])) {
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center"><h4>Input Data Service</h4></div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="pelanggan" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Perangkat (Contoh: iPhone 13)</label>
                            <input type="text" name="perangkat" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Detail Kerusakan</label>
                            <textarea name="kerusakan" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label>Estimasi Biaya (Rp)</label>
                            <input type="number" name="biaya" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Simpan Antrian</button>
                        <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>