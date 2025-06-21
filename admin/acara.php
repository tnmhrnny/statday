<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
    exit();
}

$acara = getAcara();
$error = '';
$success = '';

// Tambah acara
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_acara'])) {
    $nama_acara = $_POST['nama_acara'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    if (empty($nama_acara)) {
        $error = 'Nama acara tidak boleh kosong';
    } else {
        $id_acara = generateId('AC');
        
        $stmt = $pdo->prepare("INSERT INTO acara (id_acara, nama_acara, deskripsi) VALUES (?, ?, ?)");
        $stmt->execute([$id_acara, $nama_acara, $deskripsi]);
        
        $success = 'Acara berhasil ditambahkan';
        header('Location: acara.php');
        exit();
    }
}

// Hapus acara
if (isset($_GET['hapus'])) {
    $id_acara = $_GET['hapus'];
    
    $stmt = $pdo->prepare("DELETE FROM acara WHERE id_acara = ?");
    $stmt->execute([$id_acara]);
    
    $success = 'Acara berhasil dihapus';
    header('Location: acara.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Acara - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Kelola Acara</h2>
            <button onclick="document.getElementById('tambahAcaraModal').style.display='block'" class="btn btn-primary">
                Tambah Acara
            </button>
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
                            <th>ID Acara</th>
                            <th>Nama Acara</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($acara as $a): ?>
                        <tr>
                            <td><?= $a['id_acara'] ?></td>
                            <td><?= $a['nama_acara'] ?></td>
                            <td><?= $a['deskripsi'] ?></td>
                            <td class="table-actions">
                                <a href="tiket.php?acara=<?= $a['id_acara'] ?>" class="btn btn-secondary">Kelola Tiket</a>
                                <a href="acara.php?hapus=<?= $a['id_acara'] ?>" class="btn btn-primary" onclick="return confirm('Apakah Anda yakin ingin menghapus acara ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    
    <!-- Modal Tambah Acara -->
    <div id="tambahAcaraModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="document.getElementById('tambahAcaraModal').style.display='none'">&times;</span>
            <h2>Tambah Acara Baru</h2>
            <form action="acara.php" method="POST">
                <div class="form-group">
                    <label for="nama_acara" class="form-label">Nama Acara</label>
                    <input type="text" id="nama_acara" name="nama_acara" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                
                <button type="submit" name="tambah_acara" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
    
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: black;
        }
    </style>
    
    <script>
        // Tutup modal ketika klik di luar modal
        window.onclick = function(event) {
            if (event.target == document.getElementById('tambahAcaraModal')) {
                document.getElementById('tambahAcaraModal').style.display = "none";
            }
        }
    </script>
</body>
</html>