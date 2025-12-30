<?php
require_once 'Database.php';
require_once 'Reparasi.php';

$database = new Database();
$model = new Reparasi($database->conn);

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $data = $model->show($id);

    if (!$data) {
        header("Location: index.php");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['pelanggan'];
    $perangkat = $_POST['perangkat'];
    $kerusakan = $_POST['kerusakan'];
    $biaya = $_POST['biaya'];
    $status = $_POST['status'];

    if ($model->update($id, $nama, $perangkat, $kerusakan, $biaya, $status)) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-info text-white text-center">
                    <h4 class="mb-0">Update Status Reparasi</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $data['id'] ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Pelanggan</label>
                            <input type="text" name="pelanggan" class="form-control" value="<?= $data['pelanggan'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Perangkat</label>
                            <input type="text" name="perangkat" class="form-control" value="<?= $data['perangkat'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Detail Kerusakan</label>
                            <textarea name="kerusakan" class="form-control" rows="3" required="<?= $data['kerusakan'] ?>"><?= $data['kerusakan'] ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Biaya (Rp)</label>
                            <input type="number" name="biaya" class="form-control" value="<?= $data['biaya'] ?>" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Perbaikan</label>
                            <select name="status" class="form-select border-primary">
                                <option value="Menunggu" <?= $data['status'] == 'Menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="Dikerjakan" <?= $data['status'] == 'Dikerjakan' ? 'selected' : '' ?>>Dikerjakan</option>
                                <option value="Selesai" <?= $data['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            <a href="index.php" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>