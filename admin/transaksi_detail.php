<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
    exit();
}

$id_transaksi = $_GET['id'] ?? '';
if (!$id_transaksi) {
    header('Location: transaksi.php');
    exit();
}

// Ambil data transaksi + nama partisipan
$stmt = $pdo->prepare("SELECT t.*, p.nama FROM transaksi t JOIN partisipan p ON t.id_partisipan = p.id_partisipan WHERE t.id_transaksi = ?");
$stmt->execute([$id_transaksi]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    header('Location: transaksi.php');
    exit();
}

$detail = getDetailTransaksi($id_transaksi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Detail Transaksi #<?= $transaksi['id_transaksi'] ?></h2>
            <a href="transaksi.php" class="btn btn-outline">Kembali</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div>
                        <p><strong>Nama Partisipan:</strong> <?= $transaksi['nama'] ?></p>
                        <p><strong>Tanggal:</strong> <?= date('d M Y H:i', strtotime($transaksi['tanggal'])) ?></p>
                        <p><strong>Status:</strong> <span class="badge badge-success">Selesai</span></p>
                    </div>
                    <div style="text-align: right;">
                        <p><strong>Total Harga:</strong></p>
                        <h3 style="color: var(--primary);">Rp <?= number_format($transaksi['total_harga'], 0, ',', '.') ?></h3>
                    </div>
                </div>
                
                <table class="table">
                    <thead>
                        <tr>
                            <th>Jenis Tiket</th>
                            <th>Harga Satuan</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detail as $d): ?>
                        <tr>
                            <td><?= $d['jenis_tiket'] ?></td>
                            <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                            <td><?= $d['jumlah'] ?></td>
                            <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>