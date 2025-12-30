<?php
require_once 'Database.php';
require_once 'Reparasi.php';

$database = new Database();
$model = new Reparasi($database->conn);

if (isset($_GET['hapus'])) {
    $model->delete($_GET['hapus']);
    header("Location: index.php");
}

$data_service = $model->read();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gadget Repair Station</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }

        .top-header {
            background: linear-gradient(90deg, #1a2a3a 0%, #1a73e8 100%);
            padding: 20px 0;
            color: white;
            border-bottom: 4px solid #0d6efd;
        }
        .logo-box {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .logo-img {
            width: 45px;
            height: auto;
        }
        .logo-text {
            line-height: 1.2;
        }
        .logo-text span {
            display: block;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .main-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            margin-top: -20px;
            overflow: hidden;
        }

        .section-header {
            padding: 30px 40px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-weight: 700;
            font-size: 24px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-responsive {
            padding: 0 40px 40px;
        }
        .table thead {
            background: linear-gradient(90deg, #1a73e8, #0dcaf0);
            color: white;
        }
        .table thead th {
            padding: 16px 15px;
            font-weight: 600;
            text-transform: uppercase;
            border: none;
            letter-spacing: 0.5px;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #eee;
        }

        .badge-custom {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .bg-menunggu { background-color: #6c757d; color: white; }
        .bg-dikerjakan { background-color: #ffc107; color: #000; }
        .bg-selesai { background-color: #198754; color: white; }

        .btn-tambah {
            background-color: #0d6efd;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-tambah:hover { background-color: #0b5ed7; transform: translateY(-2px); }
        
        .btn-edit { background-color: #0dcaf0; color: white; border: none; font-size: 12px; }
        .btn-hapus { background-color: #dc3545; color: white; border: none; font-size: 12px; }
        
        .btn-sm { padding: 5px 10px; border-radius: 4px; }
    </style>
</head>
<body>

<div class="top-header">
    <div class="container">
        <div class="logo-box">
            <img src="image_88e008.png" alt="Logo" class="logo-img">
            <div class="logo-text">
                <span>Mobile Repair</span>
            </div>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="main-card mt-4">
        <div class="section-header">
            <div class="section-title">
                 Gadget Repair Station
            </div>
            <a href="tambah.php" class="btn btn-primary btn-tambah">
                + Tambah Antrian
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Perangkat</th>
                        <th>Kerusakan</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $data_service->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['pelanggan'] ?></strong></td>
                        <td><?= $row['perangkat'] ?></td>
                        <td><?= $row['kerusakan'] ?></td>
                        <td>Rp <?= number_format($row['biaya'], 0, ',', '.') ?></td>
                        <td>
                            <?php 
                                $statusClass = '';
                                if($row['status'] == 'Menunggu') $statusClass = 'bg-menunggu';
                                elseif($row['status'] == 'Dikerjakan') $statusClass = 'bg-dikerjakan';
                                elseif($row['status'] == 'Selesai') $statusClass = 'bg-selesai';
                            ?>
                            <span class="badge-custom <?= $statusClass ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="index.php?hapus=<?= $row['id'] ?>" class="btn btn-sm btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>