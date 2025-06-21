<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit();
}

$acara_id = $_GET['acara'] ?? '';
$acara = getAcara();
$selected_acara = null;

if ($acara_id) {
    foreach ($acara as $a) {
        if ($a['id_acara'] === $acara_id) {
            $selected_acara = $a;
            break;
        }
    }
    
    if (!$selected_acara) {
        header('Location: pembelian.php');
        exit();
    }
    
    $tiket = getTiketByAcara($acara_id);
}

// Proses pembelian
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['beli_tiket'])) {
    $items = [];
    
    foreach ($_POST['tiket'] as $id_tiket => $jumlah) {
        if ($jumlah > 0) {
            $tiket = getTiketById($id_tiket);
            $items[] = [
                'id_tiket' => $id_tiket,
                'jumlah' => $jumlah,
                'subtotal' => $jumlah * $tiket['harga']
            ];
        }
    }
    
    if (!empty($items)) {
        $id_transaksi = createTransaksi($user['id_partisipan'], $items);
        
        if ($id_transaksi) {
            $_SESSION['success'] = 'Pembelian tiket berhasil! ID Transaksi: ' . $id_transaksi;
            header('Location: riwayat.php');
            exit();
        } else {
            $error = 'Terjadi kesalahan saat memproses transaksi';
        }
    } else {
        $error = 'Anda belum memilih tiket';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beli Tiket - StatDay</title>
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
    
    <main class="container">
        <?php if (isset($error)): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= $error ?></span>
        </div>
        <?php endif; ?>

        <!-- Pilih Acara -->
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">Pilih Acara</h3>
            </div>
            <div class="card-body">
                <div class="event-buttons">
                    <?php foreach ($acara as $a): ?>
                    <a href="pembelian.php?acara=<?= $a['id_acara'] ?>" 
                       class="event-btn <?= $a['id_acara'] === $acara_id ? 'active' : '' ?>">
                        <?= $a['nama_acara'] ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <?php if ($selected_acara): ?>
        <!-- Form Pembelian -->
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;"><?= $selected_acara['nama_acara'] ?></h3>
            </div>
            <div class="card-body">
                <form action="pembelian.php?acara=<?= $acara_id ?>" method="POST">
                    <table>
                        <thead>
                            <tr>
                                <th>Jenis Tiket</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Jumlah</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tiket as $t): ?>
                            <tr>
                                <td><?= $t['jenis_tiket'] ?></td>
                                <td>Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                                <td><?= $t['stok'] ?></td>
                                <td>
                                    <input type="number" name="tiket[<?= $t['id_tiket'] ?>]" 
                                           min="0" max="<?= $t['stok'] ?>" value="0" 
                                           class="ticket-input" 
                                           onchange="calculateSubtotal(this, <?= $t['harga'] ?>)">
                                </td>
                                <td class="subtotal">Rp 0</td>
                            </tr>
                            <?php endforeach; ?>
                            <tr class="total-row">
                                <td colspan="4" style="text-align: right;">Total Pembayaran</td>
                                <td id="total-harga" class="total-price">Rp 0</td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="form-actions">
                        <button type="submit" name="beli_tiket" class="btn">
                            <i class="fas fa-credit-card"></i>
                            <span>Bayar Sekarang</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </main>

    <script>
        function calculateSubtotal(input, harga) {
            const jumlah = parseInt(input.value) || 0;
            const subtotal = jumlah * harga;
            
            const row = input.closest('tr');
            row.querySelector('.subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            
            calculateTotal();
        }
        
        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal').forEach(el => {
                const text = el.textContent.replace('Rp ', '').replace(/\./g, '');
                total += parseInt(text) || 0;
            });
            
            document.getElementById('total-harga').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }
    </script>
</body>
</html>