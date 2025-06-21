<?php
require_once 'config.php';

function getAcara() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM acara");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTiketByAcara($id_acara) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tiket WHERE id_acara = ?");
    $stmt->execute([$id_acara]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTiketById($id_tiket) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tiket WHERE id_tiket = ?");
    $stmt->execute([$id_tiket]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function createTransaksi($id_partisipan, $items) {
    global $pdo;
    
    try {
        $pdo->beginTransaction();
        
        $id_transaksi = generateId('TR');
        $total_harga = array_sum(array_column($items, 'subtotal'));
        
        // Insert transaksi
        $stmt = $pdo->prepare("INSERT INTO transaksi (id_transaksi, id_partisipan, total_harga) VALUES (?, ?, ?)");
        $stmt->execute([$id_transaksi, $id_partisipan, $total_harga]);
        
        // Insert detail transaksi
        foreach ($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO detail_transaksi (id_transaksi, id_tiket, jumlah, subtotal) VALUES (?, ?, ?, ?)");
            $stmt->execute([$id_transaksi, $item['id_tiket'], $item['jumlah'], $item['subtotal']]);
            
            // Update stok tiket
            $stmt = $pdo->prepare("UPDATE tiket SET stok = stok - ? WHERE id_tiket = ?");
            $stmt->execute([$item['jumlah'], $item['id_tiket']]);
        }
        
        $pdo->commit();
        return $id_transaksi;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

function getTransaksiByUser($id_partisipan) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id_partisipan = ? ORDER BY tanggal DESC");
    $stmt->execute([$id_partisipan]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getDetailTransaksi($id_transaksi) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT dt.*, t.jenis_tiket, t.harga 
                          FROM detail_transaksi dt 
                          JOIN tiket t ON dt.id_tiket = t.id_tiket 
                          WHERE dt.id_transaksi = ?");
    $stmt->execute([$id_transaksi]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk admin
function getAllTransaksi() {
    global $pdo;
    $stmt = $pdo->query("SELECT t.*, p.nama FROM transaksi t JOIN partisipan p ON t.id_partisipan = p.id_partisipan ORDER BY tanggal DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllPartisipan() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM partisipan ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function updateTiket($id_tiket, $jenis_tiket, $harga, $stok) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE tiket SET jenis_tiket = ?, harga = ?, stok = ? WHERE id_tiket = ?");
        $stmt->execute([$jenis_tiket, $harga, $stok, $id_tiket]);
        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        // Anda bisa log error ini jika diperlukan
        return false;
    }
}
?>