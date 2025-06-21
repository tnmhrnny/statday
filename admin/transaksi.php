<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
    exit();
}

$transaksi = getAllTransaksi();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Daftar Transaksi</h2>
        </div>
        
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Nama Partisipan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $tr): ?>
                        <tr>
                            <td><?= $tr['id_transaksi'] ?></td>
                            <td><?= $tr['nama'] ?></td>
                            <td><?= date('d M Y H:i', strtotime($tr['tanggal'])) ?></td>
                            <td>Rp <?= number_format($tr['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge badge-success">Selesai</span>
                            </td>
                            <td class="table-actions">
                                <!-- Perbaikan link detail -->
                                <a href="transaksi_detail.php?id=<?= $tr['id_transaksi'] ?>" 
                                   class="btn btn-primary"
                                   title="Lihat detail transaksi">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>