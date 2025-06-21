<?php
// Perbaikan path require
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit();
}

$acara = getAcara();
$transaksi = getTransaksiByUser($user['id_partisipan']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StatDay</title>
    <!-- Perbaikan path CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <!-- Perbaikan path gambar -->
                <img src="../assets/images/logo.png" alt="StatDay Logo">
                <h1>StatDay</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="pembelian.php">Beli Tiket</a></li>
                    <li><a href="riwayat.php">Riwayat Transaksi</a></li>
                    <li><a href="profile.php">Profil</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span><?= $user['nama'] ?></span>
                <a href="../logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </header>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Selamat Datang, <?= $user['nama'] ?></h2>
        </div>
        
        <div class="card-grid">
            <?php foreach ($acara as $a): ?>
            <div class="card">
                <div class="card-header">
                    <h3><?= $a['nama_acara'] ?></h3>
                </div>
                <div class="card-body">
                    <p class="card-text"><?= $a['deskripsi'] ?></p>
                    <a href="pembelian.php?acara=<?= $a['id_acara'] ?>" class="btn btn-secondary">Lihat Tiket</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3>Transaksi Terakhir</h3>
            </div>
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
                        <?php foreach (array_slice($transaksi, 0, 3) as $tr): ?>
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
                <a href="riwayat.php" class="btn btn-outline">Lihat Semua Transaksi</a>
                <?php else: ?>
                <p>Anda belum memiliki transaksi.</p>
                <a href="pembelian.php" class="btn btn-primary">Beli Tiket Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>