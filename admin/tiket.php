<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] !== 'admin') {
    header('Location: ../user/dashboard.php');
    exit();
}

$acara_id = $_GET['acara'] ?? '';
$acara = getAcara();
$selected_acara = null;
$tiket = [];

if ($acara_id) {
    foreach ($acara as $a) {
        if ($a['id_acara'] === $acara_id) {
            $selected_acara = $a;
            break;
        }
    }
    
    if (!$selected_acara) {
        header('Location: tiket.php');
        exit();
    }
    
    $tiket = getTiketByAcara($acara_id);
}

$error = '';
$success = '';

// Tambah tiket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_tiket'])) {
    $jenis_tiket = trim($_POST['jenis_tiket'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    
    if (empty($jenis_tiket) || empty($acara_id)) {
        $error = 'Semua field harus diisi';
    } else {
        $id_tiket = generateId('TK');
        
        $stmt = $pdo->prepare("INSERT INTO tiket (id_tiket, id_acara, jenis_tiket, harga, stok) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_tiket, $acara_id, $jenis_tiket, $harga, $stok]);
        
        $success = 'Tiket berhasil ditambahkan';
        header("Location: tiket.php?acara=$acara_id");
        exit();
    }
}

// Update tiket
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_tiket'])) {
    $id_tiket = $_POST['id_tiket'] ?? '';
    $jenis_tiket = trim($_POST['jenis_tiket'] ?? '');
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    
    if (empty($jenis_tiket)) {
        $error = 'Semua field harus diisi';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE tiket SET jenis_tiket = ?, harga = ?, stok = ? WHERE id_tiket = ?");
            $stmt->execute([$jenis_tiket, $harga, $stok, $id_tiket]);
            
            if ($stmt->rowCount() > 0) {
                $success = 'Tiket berhasil diperbarui';
                header("Location: tiket.php?acara=$acara_id");
                exit();
            } else {
                $error = 'Tidak ada perubahan data atau tiket tidak ditemukan';
            }
        } catch (PDOException $e) {
            $error = 'Gagal memperbarui tiket: ' . $e->getMessage();
        }
    }
}

// Hapus tiket
if (isset($_GET['hapus'])) {
    $id_tiket = $_GET['hapus'];
    
    $stmt = $pdo->prepare("DELETE FROM tiket WHERE id_tiket = ?");
    $stmt->execute([$id_tiket]);
    
    $success = 'Tiket berhasil dihapus';
    header("Location: tiket.php?acara=$acara_id");
    exit();
}

// Ambil data tiket untuk edit
$tiket_to_edit = null;
if (isset($_GET['edit'])) {
    $tiket_to_edit = getTiketById($_GET['edit']);
    if (!$tiket_to_edit || $tiket_to_edit['id_acara'] !== $acara_id) {
        header("Location: tiket.php?acara=$acara_id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tiket - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }
        
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 5px;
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
        
        /* Style untuk sorting */
        .sortable {
            cursor: pointer;
            position: relative;
            padding-right: 20px;
        }
        
        .sortable:after {
            content: "";
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 5px solid transparent;
            border-right: 5px solid transparent;
            border-top: 5px solid #333;
            opacity: 0.5;
        }
        
        .sortable.asc:after {
            border-top: none;
            border-bottom: 5px solid #333;
        }
        
        .sortable.desc:after {
            border-top: 5px solid #333;
            border-bottom: none;
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Kelola Tiket</h2>
            <?php if ($selected_acara): ?>
            <button onclick="resetAndShowModal()" class="btn btn-primary">
                Tambah Tiket
            </button>
            <?php endif; ?>
        </div>
        
        <?php if ($error): ?>
        <div class="alert alert-error"><?= $error ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h3>Pilih Acara</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <?php foreach ($acara as $a): ?>
                    <a href="tiket.php?acara=<?= $a['id_acara'] ?>" 
                       class="btn <?= $a['id_acara'] === $acara_id ? 'btn-primary' : 'btn-outline' ?>">
                        <?= $a['nama_acara'] ?>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <?php if ($selected_acara): ?>
        
        <div class="card">
            <div class="card-header">
                <h3>Tiket <?= $selected_acara['nama_acara'] ?></h3>
                <div class="search-box">
                    <input class="form-control" type="text" id="searchInput" placeholder="Cari tiket..." onkeyup="searchTable()">
                </div>
            </div>
            <div class="card-body">
                <?php if (count($tiket) > 0): ?>
                <table class="table" id="tiketTable">
                    <thead>
                        <tr>
                            <th class="sortable" onclick="sortTable(0)">ID Tiket</th>
                            <th class="sortable" onclick="sortTable(1)">Jenis Tiket</th>
                            <th class="sortable" onclick="sortTable(2)">Harga</th>
                            <th class="sortable" onclick="sortTable(3)">Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($tiket as $t): ?>
                        <tr>
                            <td><?= $t['id_tiket'] ?></td>
                            <td><?= $t['jenis_tiket'] ?></td>
                            <td data-sort="<?= $t['harga'] ?>">Rp <?= number_format($t['harga'], 0, ',', '.') ?></td>
                            <td><?= $t['stok'] ?></td>
                            <td class="table-actions">
                                <a href="tiket.php?acara=<?= $acara_id ?>&edit=<?= $t['id_tiket'] ?>" class="btn btn-secondary">Edit</a>
                                <a class="btn btn-primary" href="tiket.php?acara=<?= $acara_id ?>&hapus=<?= $t['id_tiket'] ?>" 
                                class="btn btn-danger" 
                                onclick="return confirm('Apakah Anda yakin ingin menghapus tiket ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <p>Belum ada tiket untuk acara ini.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </main>
    
    <!-- Modal Tambah/Edit Tiket -->
    <div id="tiketModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="hideModal()">&times;</span>
            <h2 id="modalTitle"><?= $tiket_to_edit ? 'Edit Tiket' : 'Tambah Tiket Baru' ?></h2>
            <form action="tiket.php?acara=<?= $acara_id ?>" method="POST">
                <?php if ($tiket_to_edit): ?>
                <input type="hidden" name="id_tiket" value="<?= $tiket_to_edit['id_tiket'] ?>">
                <?php endif; ?>
                
                <input type="hidden" name="id_acara" value="<?= $acara_id ?>">
                
                <div class="form-group">
                    <label for="jenis_tiket" class="form-label">Jenis Tiket</label>
                    <input type="text" id="jenis_tiket" name="jenis_tiket" class="form-control" 
                        value="<?= $tiket_to_edit ? $tiket_to_edit['jenis_tiket'] : '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="harga" class="form-label">Harga</label>
                    <input type="number" id="harga" name="harga" class="form-control" 
                        min="0" value="<?= $tiket_to_edit ? $tiket_to_edit['harga'] : '0' ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="stok" class="form-label">Stok</label>
                    <input type="number" id="stok" name="stok" class="form-control" 
                        min="0" value="<?= $tiket_to_edit ? $tiket_to_edit['stok'] : '0' ?>" required>
                </div>
                
                <button type="submit" name="<?= $tiket_to_edit ? 'update_tiket' : 'tambah_tiket' ?>" class="btn btn-primary">
                    <?= $tiket_to_edit ? 'Update' : 'Simpan' ?>
                </button>
            </form>
        </div>
    </div>
<script>
    // Fungsi untuk mereset form dan menampilkan modal
    function resetAndShowModal() {
        // Reset form
        document.getElementById('jenis_tiket').value = '';
        document.getElementById('harga').value = '0';
        document.getElementById('stok').value = '0';
        
        // Update judul modal
        document.getElementById('modalTitle').textContent = 'Tambah Tiket Baru';
        
        // Update nama tombol submit
        const submitBtn = document.querySelector('button[type="submit"]');
        submitBtn.name = 'tambah_tiket';
        submitBtn.textContent = 'Simpan';
        
        // Tampilkan modal
        showModal();
    }

    // Fungsi untuk modal edit
    function showEditModal() {
        // Judul modal sudah di-set oleh PHP
        // Nama tombol submit sudah di-set oleh PHP
        showModal();
    }

    // Modifikasi fungsi showModal yang ada menjadi:
    function showModal() {
        document.getElementById('tiketModal').style.display = 'block';
    }
    
    function hideModal() {
        document.getElementById('tiketModal').style.display = 'none';
        // Redirect untuk menghapus parameter edit dari URL
        window.history.replaceState({}, document.title, window.location.pathname + '?acara=<?= $acara_id ?>');
    }
    
    // Tutup modal ketika klik close button atau di luar modal
    window.onclick = function(event) {
        const modal = document.getElementById('tiketModal');
        if (event.target == modal || event.target.classList.contains('close')) {
            hideModal();
        }
    }
    
    // Fungsi pencarian
    function searchTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toUpperCase();
        const table = document.getElementById('tiketTable');
        const tr = table.getElementsByTagName('tr');
        
        for (let i = 1; i < tr.length; i++) {
            const td = tr[i].getElementsByTagName('td')[1];
            if (td) {
                const txtValue = td.textContent || td.innerText;
                tr[i].style.display = txtValue.toUpperCase().includes(filter) ? '' : 'none';
            }
        }
    }

    
    // Fungsi sorting tabel
    function sortTable(columnIndex) {
        const table = document.getElementById('tiketTable');
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const header = table.querySelectorAll('th')[columnIndex];
        
        // Tentukan arah sorting
        const isAsc = header.classList.contains('asc');
        const isDesc = header.classList.contains('desc');
        
        // Reset semua header
        table.querySelectorAll('th').forEach(th => {
            th.classList.remove('asc', 'desc');
        });
        
        // Set arah sorting baru
        if (!isAsc && !isDesc) {
            header.classList.add('asc');
        } else if (isAsc) {
            header.classList.add('desc');
        } else {
            header.classList.remove('desc');
        }
        
        // Sort rows
        rows.sort((a, b) => {
            let aValue = a.cells[columnIndex].textContent || a.cells[columnIndex].innerText;
            let bValue = b.cells[columnIndex].textContent || b.cells[columnIndex].innerText;
            
            // Gunakan data-sort jika ada (untuk angka yang diformat)
            if (a.cells[columnIndex].hasAttribute('data-sort')) {
                aValue = a.cells[columnIndex].getAttribute('data-sort');
                bValue = b.cells[columnIndex].getAttribute('data-sort');
            }
            
            // Konversi ke angka jika memungkinkan
            if (!isNaN(aValue) && !isNaN(bValue)) {
                aValue = parseFloat(aValue);
                bValue = parseFloat(bValue);
            }
            
            // Bandingkan
            if (header.classList.contains('asc')) {
                return aValue > bValue ? 1 : -1;
            } else if (header.classList.contains('desc')) {
                return aValue < bValue ? 1 : -1;
            }
            return 0;
        });
        
        // Bersihkan dan tambahkan kembali rows yang sudah diurutkan
        while (tbody.firstChild) {
            tbody.removeChild(tbody.firstChild);
        }
        
        rows.forEach(row => tbody.appendChild(row));
    }
    
    // Tampilkan modal jika ada parameter edit
    <?php if ($tiket_to_edit): ?>
    document.addEventListener('DOMContentLoaded', function() {
        showModal();
    });
    <?php endif; ?>
</script>
</body>
</html>