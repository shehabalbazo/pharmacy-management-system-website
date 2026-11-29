<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";

if (isset($_POST["ekle"])) {

    $isim = $_POST["isim"];
    $soyisim = $_POST["soyisim"];
    $telefon = $_POST["telefon"];

    $sql = "INSERT INTO hastalar (hasta_isim, hasta_soyisim, telefon) VALUES ('$isim', '$soyisim', '$telefon')";

    if (mysqli_query($connect, $sql)) {
        $message = "Hasta başarıyla eklendi!";
    } else {
        $message = "Hata oluştu";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hasta Ekle</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="form-body">
    <div class="form-container">
        <h2 class="form-title">🧑‍⚕️ Hasta Ekle</h2>

        <?php if (!empty($message)): ?>
            <div class="auth-message <?php echo strpos($message, 'Hata') !== false ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-box">

            <input type="text" name="isim" placeholder="İsim" required> <br><br>

            <input type="text" name="soyisim" placeholder="Soyisim" required> <br><br>

            <input type="text" name="telefon" placeholder="Telefon" required> <br><br>

            <button type="submit" name="ekle" class="btn-primary">Ekle</button>

        </form>

        <br>
        <a href="../dashboard.php" class="back-link">← Geri</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="../assets/script.js"></script>

</body>

</html>