
    <header style="background-color: #c62828; color: white; padding: 15px 0;">
        <div class="container" style="width: 90%; max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
            <div class="logo" style="display: flex; align-items: center; gap: 10px;">
                <img src="/statday/assets/images/logo.png" alt="StatDay Logo"
                     style="height: 40px; 
                            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.7)) 
                                   drop-shadow(0 0 15px rgba(212, 175, 55, 0.4));
                            transition: all 0.3s ease;">
                <h1 style="margin: 0; font-size: 1.5rem;">StatDay</h1>
            </div>
            <nav>
                <ul style="display: flex; list-style: none; gap: 20px; margin: 0; padding: 0;">
                    <li><a href="/statday/user/dashboard.php" style="color: white; text-decoration: none; font-weight: bold;">Dashboard</a></li>
                    <li><a href="/statday/user/pembelian.php" style="color: white; text-decoration: none;">Beli Tiket</a></li>
                    <li><a href="/statday/user/riwayat.php" style="color: white; text-decoration: none;">Riwayat Transaksi</a></li>
                    <li><a href="/statday/user/profile.php" style="color: white; text-decoration: none;">Profil</a></li>
                </ul>
            </nav>
            <div class="user-menu" style="display: flex; align-items: center; gap: 15px;">
                <span style="color: white;"><?= htmlspecialchars($user['nama']) ?></span>
                <a href="/statday/logout.php" style="color: white; text-decoration: none; border: 1px solid white; padding: 5px 10px; border-radius: 4px;">Logout</a>
            </div>
        </div>
    </header>