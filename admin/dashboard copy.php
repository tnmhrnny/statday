<?php
// Pastikan path ini benar
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php'; // Ini yang paling penting

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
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
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Admin Dashboard</h2>
        </div>
        
        <div class="card-grid">
            <div class="card">
                <div class="card-header">
                    <h3>Total Acara</h3>
                </div>
                <div class="card-body">
                    <h4 class="card-title"><?= count($acara) ?></h4>
                    <p class="card-text">Acara tersedia</p>
                    <a href="acara.php" class="btn btn-secondary">Kelola Acara</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Total Transaksi</h3>
                </div>
                <div class="card-body">
                    <h4 class="card-title"><?= count($transaksi) ?></h4>
                    <p class="card-text">Transaksi berhasil</p>
                    <a href="transaksi.php" class="btn btn-secondary">Lihat Transaksi</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h3>Total Partisipan</h3>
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
                <h3>Transaksi Terbaru</h3>
            </div>
            <div class="card-body">
                <table class="table">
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
                            <td><?= $tr['id_transaksi'] ?></td>
                            <td><?= $tr['nama'] ?></td>
                            <td><?= date('d M Y H:i', strtotime($tr['tanggal'])) ?></td>
                            <td>Rp <?= number_format($tr['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="transaksi_detail.php?id=<?= $tr['id_transaksi'] ?>" class="btn btn-primary">Detail</a>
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