<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit();
}

$id_transaksi = $_GET['id'] ?? '';
if (!$id_transaksi) {
    header('Location: riwayat.php');
    exit();
}

// Cek apakah transaksi milik user ini
$stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ? AND id_partisipan = ?");
$stmt->execute([$id_transaksi, $user['id_partisipan']]);
$transaksi = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$transaksi) {
    header('Location: riwayat.php');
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
            <a href="riwayat.php" class="btn btn-outline">Kembali</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; margin-bottom: 1.5rem;">
                    <div>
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
                
                <div style="text-align: center; margin-top: 2rem;">
                    <p>Terima kasih telah membeli tiket StatDay!</p>
                    <a href="pembelian.php" class="btn btn-primary">Beli Tiket Lainnya</a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>