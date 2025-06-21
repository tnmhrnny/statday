
    <header>
        <div class="container header-content">
            <div class="logo">
                <img src="../assets/images/logo.png" alt="StatDay Logo"
                     style="height: 40px; 
                            filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.7)) 
                                   drop-shadow(0 0 15px rgba(212, 175, 55, 0.4));
                            transition: all 0.3s ease;">
                <h1>StatDay</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="acara.php">Acara</a></li>
                    <li><a href="tiket.php">Tiket</a></li>
                    <li><a href="transaksi.php">Transaksi</a></li>
                    <li><a href="partisipan.php">Partisipan</a></li>
                </ul>
            </nav>
            <div class="user-menu">
                <span><?= $user['nama'] ?></span>
                <a href="../logout.php" class="btn btn-outline">Logout</a>
            </div>
        </div>
    </header>