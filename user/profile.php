<?php
require_once '../includes/auth.php';
require_once '../includes/functions.php';

if ($user['role'] === 'admin') {
    header('Location: ../admin/dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $asal_instansi = $_POST['asal_instansi'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (!empty($password)) {
        if ($password !== $confirm_password) {
            $error = 'Password dan konfirmasi password tidak sama';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("UPDATE partisipan SET nama = ?, no_hp = ?, asal_instansi = ?, password = ? WHERE id_partisipan = ?");
            $stmt->execute([$nama, $no_hp, $asal_instansi, $hashed_password, $user['id_partisipan']]);
            
            $success = 'Profil berhasil diperbarui';
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['no_hp'] = $no_hp;
            $_SESSION['user']['asal_instansi'] = $asal_instansi;
        }
    } else {
        $stmt = $pdo->prepare("UPDATE partisipan SET nama = ?, no_hp = ?, asal_instansi = ? WHERE id_partisipan = ?");
        $stmt->execute([$nama, $no_hp, $asal_instansi, $user['id_partisipan']]);
        
        $success = 'Profil berhasil diperbarui';
        $_SESSION['user']['nama'] = $nama;
        $_SESSION['user']['no_hp'] = $no_hp;
        $_SESSION['user']['asal_instansi'] = $asal_instansi;
    }
}

// Refresh user data
$stmt = $pdo->prepare("SELECT * FROM partisipan WHERE id_partisipan = ?");
$stmt->execute([$user['id_partisipan']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$_SESSION['user'] = $user;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - StatDay</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include "header.php"; ?>
    
    <main class="container dashboard">
        <div class="dashboard-header">
            <h2 class="dashboard-title">Profil Saya</h2>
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
                <form action="profile.php" method="POST">
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" class="form-control" value="<?= $user['nama'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?= $user['email'] ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <input type="tel" id="no_hp" name="no_hp" class="form-control" value="<?= $user['no_hp'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="asal_instansi" class="form-label">Asal Instansi</label>
                        <input type="text" id="asal_instansi" name="asal_instansi" class="form-control" value="<?= $user['asal_instansi'] ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password Baru (kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" id="password" name="password" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>