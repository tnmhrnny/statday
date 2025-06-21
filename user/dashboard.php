<?php
// Perbaikan path dengan absolute path
require_once $_SERVER['DOCUMENT_ROOT'] . '/statday/includes/auth.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/statday/includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: /statday/admin/dashboard.php');
    exit();
}

$acara = getAcara();
$transaksi = getTransaksiByUser($user['id_partisipan']);

// Debugging
// echo "<pre>"; print_r($acara); echo "</pre>";
// echo "<pre>"; print_r($transaksi); echo "</pre>";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StatDay</title>
    <!-- Gunakan base URL untuk path yang konsisten -->
    <link rel="stylesheet" href="/statday/assets/css/style.css">
    <style>
        /* Fallback jika CSS eksternal gagal load */
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .card { border: 1px solid #ddd; border-radius: 5px; padding: 15px; margin: 10px 0; }
        .card-header { background-color: #c62828; color: white; padding: 10px; border-radius: 5px 5px 0 0; }
        .btn { display: inline-block; padding: 8px 15px; background-color: #c62828; color: white; text-decoration: none; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 10px; text-align: left; }
    </style>
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container" style="width: 90%; max-width: 1200px; margin: 20px auto;">
        <div style="margin-bottom: 30px;">
            <h2>Selamat Datang, <?= htmlspecialchars($user['nama']) ?></h2>
        </div>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <?php foreach ($acara as $a): ?>
            <div class="card">
                <div class="card-header">
                    <h3 style="margin: 0;"><?= htmlspecialchars($a['nama_acara']) ?></h3>
                </div>
                <div class="card-body" style="padding: 15px;">
                    <p style="margin-bottom: 15px;"><?= htmlspecialchars($a['deskripsi']) ?></p>
                    <a href="/statday/user/pembelian.php?acara=<?= $a['id_acara'] ?>" style="background-color: #c62828; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; display: inline-block;">Lihat Tiket</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">Transaksi Terakhir</h3>
            </div>
            <div class="card-body" style="padding: 15px;">
                <?php if (count($transaksi) > 0): ?>
                <table style="width: 100%; margin-bottom: 15px;">
                    <thead>
                        <tr style="background-color: #c62828; color: white;">
                            <th style="padding: 10px;">ID Transaksi</th>
                            <th style="padding: 10px;">Tanggal</th>
                            <th style="padding: 10px;">Total Harga</th>
                            <th style="padding: 10px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($transaksi, 0, 3) as $tr): ?>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= htmlspecialchars($tr['id_transaksi']) ?></td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;"><?= date('d M Y H:i', strtotime($tr['tanggal'])) ?></td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">Rp <?= number_format($tr['total_harga'], 0, ',', '.') ?></td>
                            <td style="padding: 10px; border-bottom: 1px solid #ddd;">
                                <a href="/statday/user/riwayat_detail.php?id=<?= $tr['id_transaksi'] ?>" style="background-color: #c62828; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">Detail</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <a href="/statday/user/riwayat.php" style="color: #c62828; text-decoration: none; border: 1px solid #c62828; padding: 8px 15px; border-radius: 4px; display: inline-block;">Lihat Semua Transaksi</a>
                <?php else: ?>
                <p style="margin-bottom: 15px;">Anda belum memiliki transaksi.</p>
                <a href="/statday/user/pembelian.php" style="background-color: #c62828; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; display: inline-block;">Beli Tiket Sekarang</a>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>