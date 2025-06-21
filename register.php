<?php
require_once 'includes/config.php';

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $asal_instansi = $_POST['asal_instansi'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if ($password !== $confirm_password) {
        $error = 'Password dan konfirmasi password tidak sama';
    } else {
        // Cek email sudah terdaftar
        $stmt = $pdo->prepare("SELECT * FROM partisipan WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar';
        } else {
            $id_partisipan = generateId('P');
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare("INSERT INTO partisipan (id_partisipan, nama, email, no_hp, asal_instansi, password) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_partisipan, $nama, $email, $no_hp, $asal_instansi, $hashed_password]);
            
            $_SESSION['success'] = 'Pendaftaran berhasil. Silakan login.';
            header('Location: login.php');
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - StatDay</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="assets/images/logo.png" alt="StatDay Logo">
                <h1>StatDay</h1>
            </div>
        </div>
    </header>
    
    <main class="container auth-container">
        <div class="auth-card">
            <h2 class="auth-title">Daftar Akun StatDay</h2>
            
            <?php if ($error): ?>
                <div style="color: red; margin-bottom: 1rem; text-align: center;"><?= $error ?></div>
            <?php endif; ?>
            
            <form action="register.php" method="POST">
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="no_hp" class="form-label">Nomor HP</label>
                    <input type="tel" id="no_hp" name="no_hp" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="asal_instansi" class="form-label">Asal Instansi</label>
                    <input type="text" id="asal_instansi" name="asal_instansi" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
            </form>
            
            <div class="auth-footer">
                <p>Sudah punya akun? <a href="login.php">Login disini</a></p>
            </div>
        </div>
    </main>
</body>
</html>