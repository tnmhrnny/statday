<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit();
}

$transaksi = getTransaksiByUser($user['id_partisipan']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Riwayat Transaksi</h2>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
        <div style="color: green; margin-bottom: 1rem; padding: 1rem; background-color: #eeffee; border-radius: 4px;">
            <?= $_SESSION['success'] ?>
            <?php unset($_SESSION['success']); ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <?php if (count($transaksi) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transaksi as $tr): ?>
                        <tr>
                            <td><?= $tr['id_transaksi'] ?></td>
                            <td><?= date('d M Y H:i', strtotime($tr['tanggal'])) ?></td>
                            <td>Rp <?= number_format($tr['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <a href="riwayat_detail.php?id=<?= $tr['id_transaksi'] ?>" class="btn btn-primary">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>Anda belum memiliki transaksi.</p>
                <a href="pembelian.php" class="btn btn-primary">Beli Tiket Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>