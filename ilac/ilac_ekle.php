<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST["ekle"])) {

    $ad = $_POST["ilac_adi"];
    $fiyat = $_POST["fiyat"];
    $stok = $_POST["stok"];

    $sql = "INSERT INTO ilaclar (ilac_adi, fiyat, stok) VALUES ('$ad', '$fiyat', '$stok')";

    if (mysqli_query($connect, $sql)) {
        $message = "İlaç başarıyla eklendi!";
    } 
    else {
        $message = "Hata oluştu!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İlaç Ekle</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="form-body">
    <div class="form-container">

        <h2 class="form-title">💊 İlaç Ekle</h2>

        <?php if (!empty($message)): ?>
            <div class="auth-message <?php echo strpos($message, 'Hata') !== false ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-box">

            <input type="text" placeholder="İlaç Adı" name="ilac_adi" required>

            <input type="text" placeholder="İlaç Fiyatı" name="fiyat" required>

            <input type="number" placeholder="Stok" name="stok" required>

            <button type="submit" name="ekle" class="btn-primary">Ekle</button>

        </form>

        <a href="../dashboard.php" class="back-link">← Geri</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

</body>
</html>
