<?php
// Pastikan path ini benar
require_once $_SERVER['DOCUMENT_ROOT'] . '/statday/includes/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/statday/includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: /statday/user/dashboard.php');
    exit();
}

$acara = getAcara();
$transaksi = getAllTransaksi();
$partisipan = getAllPartisipan();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - StatDay</title>
    <!-- Gunakan base URL untuk path yang konsisten -->
    <link rel="stylesheet" href="/statday/assets/css/style.css">
    <style>
        /* Fallback jika CSS eksternal gagal load */
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f5f5f5;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 20px auto;
        }
        .card { 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            margin-bottom: 20px;
            background-color: white;
        }
        .card-header { 
            background-color: #c62828; 
            color: white; 
            padding: 10px 15px; 
            border-radius: 5px 5px 0 0; 
        }
        .card-body {
            padding: 15px;
        }
        .btn { 
            display: inline-block; 
            padding: 8px 15px; 
            background-color: #c62828; 
            color: white; 
            text-decoration: none; 
            border-radius: 4px; 
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #b71c1c;
        }
        .btn-secondary {
            background-color: #757575;
        }
        .btn-secondary:hover {
            background-color: #616161;
        }
        .btn-outline {
            background-color: transparent;
            color: #c62828;
            border: 1px solid #c62828;
        }
        .btn-outline:hover {
            background-color: #ffebee;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px;
        }
        th, td { 
            padding: 10px; 
            text-align: left; 
            border-bottom: 1px solid #ddd;
        }
        th { 
            background-color: #c62828; 
            color: white; 
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .dashboard-header {
            margin-bottom: 30px;
        }
        .dashboard-title {
            margin: 0;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .card-title {
            margin: 0 0 5px 0;
            font-size: 1.5rem;
        }
        .card-text {
            margin: 0 0 10px 0;
            color: #666;
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Selamat Datang, <?= htmlspecialchars($user['nama']) ?></h2>
        </div>
        
        <div class="card-grid">
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;">Total Acara</h3>
                </div>
                <div class="card-body">
                    <h4 class="card-title"><?= count($acara) ?></h4>
                    <p class="card-text">Acara tersedia</p>
                    <a href="acara.php" class="btn btn-secondary">Kelola Acara</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;">Total Transaksi</h3>
                </div>
                <div class="card-body">
                    <h4 class="card-title"><?= count($transaksi) ?></h4>
                    <p class="card-text">Transaksi berhasil</p>
                    <a href="transaksi.php" class="btn btn-secondary">Lihat Transaksi</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;">Total Partisipan</h3>
                </div>
                <div class="card-body">
                    <h4 class="card-title"><?= count($partisipan) ?></h4>
                    <p class="card-text">Pengguna terdaftar</p>
                    <a href="partisipan.php" class="btn btn-secondary">Kelola Partisipan</a>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">Transaksi Terbaru</h3>
            </div>
            <div class="card-body">
                <table>
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Partisipan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($transaksi, 0, 5) as $tr): ?>
                        <tr>
                            <td><?= htmlspecialchars($tr['id_transaksi']) ?></td>
                            <td><?= htmlspecialchars($tr['nama']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($tr['tanggal'])) ?></td>
                            <td>Rp <?= number_format($tr['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="transaksi_detail.php?id=<?= $tr['id_transaksi'] ?>" class="btn">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="transaksi.php" class="btn btn-outline">Lihat Semua Transaksi</a>
            </div>
        </div>
    </main>
</body>
</html>