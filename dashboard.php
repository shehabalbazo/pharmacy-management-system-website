<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username = mb_strtoupper($_SESSION["username"]);
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="assets/photos/lg.jpg">
</head>

<body class="dash-body">
    <div class="dash-container">

        <h1 class="dash-title">Tekrar hoş geldin, <span><?php echo $username; ?></span> 👋</h1>
        <p class="dash-subtitle">Yapmak istediğin işlemi aşağıdan seçebilirsin.</p>

        <div class="dash-grid">

            <a href="ilac/ilac_ekle.php" class="dash-card">
                <span class="icon">💊</span>
                <h3>İlaç Ekle</h3>
            </a>

            <a href="ilac/ilac_list.php" class="dash-card">
                <span class="icon">📦</span>
                <h3>İlaç Listesi</h3>
            </a>

            <a href="hasta/hasta_ekle.php" class="dash-card">
                <span class="icon">🧑‍⚕️</span>
                <h3>Hasta Ekle</h3>
            </a>

            <a href="hasta/hasta_list.php" class="dash-card">
                <span class="icon">📋</span>
                <h3>Hasta Listesi</h3>
            </a>

            <a href="recete/recete_ekle.php" class="dash-card">
                <span class="icon">📝</span>
                <h3>Reçete Oluştur</h3>
            </a>

            <a href="recete/recete_list.php" class="dash-card">
                <span class="icon">📄</span>
                <h3>Reçete Listesi</h3>
            </a>

        </div>

        <a href="logout.php" class="logout-btn">Çıkış Yap</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="assets/dashboard.js"></script>
</body>

</html>