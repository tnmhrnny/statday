<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
    exit();
}

$partisipan = getAllPartisipan();
$error = '';
$success = '';

// Hapus partisipan
if (isset($_GET['hapus'])) {
    $id_partisipan = $_GET['hapus'];
    
    // Jangan biarkan admin menghapus dirinya sendiri
    if ($id_partisipan === $user['id_partisipan']) {
        $error = 'Anda tidak dapat menghapus akun sendiri';
    } else {
        $stmt = $pdo->prepare("DELETE FROM partisipan WHERE id_partisipan = ?");
        $stmt->execute([$id_partisipan]);
        
        $success = 'Partisipan berhasil dihapus';
        header('Location: partisipan.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Partisipan - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Daftar Partisipan</h2>
        </div>
        
        <?php if ($error): ?>
        <div style="color: red; margin-bottom: 1rem; padding: 1rem; background-color: #ffeeee; border-radius: 4px;">
            <?= $error ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div style="color: green; margin-bottom: 1rem; padding: 1rem; background-color: #eeffee; border-radius: 4px;">
            <?= $success ?>
        </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID Partisipan</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Asal Instansi</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($partisipan as $p): ?>
                        <tr>
                            <td><?= $p['id_partisipan'] ?></td>
                            <td><?= $p['nama'] ?></td>
                            <td><?= $p['email'] ?></td>
                            <td><?= $p['no_hp'] ?></td>
                            <td><?= $p['asal_instansi'] ?></td>
                            <td><?= ucfirst($p['role']) ?></td>
                            <td class="table-actions">
                                <a href="partisipan.php?hapus=<?= $p['id_partisipan'] ?>" 
                                   class="btn btn-primary" 
                                   onclick="return confirm('Apakah Anda yakin ingin menghapus partisipan ini?')">
                                    Hapus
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