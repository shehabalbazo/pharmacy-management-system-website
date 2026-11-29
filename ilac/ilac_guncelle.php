<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

$ilac = mysqli_fetch_assoc(mysqli_query($connect, "SELECT * FROM ilaclar WHERE ilac_id=$id"));

$message = "";

if (isset($_POST["guncelle"])) {

    $ad = $_POST["ilac_adi"];
    $fiyat = $_POST["fiyat"];
    $stok = $_POST["stok"];

    $sql = "UPDATE ilaclar SET ilac_adi='$ad', fiyat='$fiyat', stok='$stok' WHERE ilac_id=$id";
    mysqli_query($connect, $sql);

    $message = "İlaç başarıyla güncellendi!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>İlaç Güncelle</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="assets/photos/lg.jpg">
</head>
<body class="form-body">

    <div class="form-container">

        <h2 class="form-title">💊 İlaç Güncelle</h2>

        <?php if (!empty($message)): ?>
            <p class="auth-message"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" class="form-box">

            <input type="text" name="ilac_adi" value="<?php echo $ilac['ilac_adi']; ?>" required>

            <input type="text" name="fiyat" value="<?php echo $ilac['fiyat']; ?>" required>

            <input type="number" name="stok" value="<?php echo $ilac['stok']; ?>" required>

            <button type="submit" name="guncelle" class="btn-primary">Güncelle</button>

        </form>

        <a class="back-link" href="ilac_list.php">← Geri</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="../assets/script.js"></script>
</body>
</html>
