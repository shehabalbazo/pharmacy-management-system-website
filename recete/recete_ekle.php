<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if (isset($_POST["ekle"])) {

    $hasta_id = $_POST["hasta_id"];
    $ilac_id = $_POST["ilac_id"];
    $adet = $_POST["adet"];

    // Mevcut stok kontrolü
    $stokQuery = mysqli_query($connect, "SELECT stok, fiyat FROM ilaclar WHERE ilac_id = $ilac_id");
    $stokRow = mysqli_fetch_assoc($stokQuery);

    $mevcutStok = $stokRow["stok"];
    $birim_fiyat = $stokRow["fiyat"];

    if ($adet > $mevcutStok) {
        $message = "⚠ Stok yetersiz! (Mevcut: $mevcutStok)";
    } 
    else {
        // Reçete ekle
        mysqli_query($connect, "INSERT INTO receteler (hasta_id, ilac_id, adet, birim_fiyat, tarih) VALUES ($hasta_id, $ilac_id, $adet, $birim_fiyat, NOW())");

        // Stok düş
        mysqli_query($connect, "UPDATE ilaclar SET stok = stok - $adet WHERE ilac_id = $ilac_id");

        $message = "✔ Reçete başarıyla eklendi!";
    }
}

$ilacResult = mysqli_query($connect, "SELECT * FROM ilaclar WHERE durum = 1");
$hastaResult = mysqli_query($connect, "SELECT * FROM hastalar");
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Reçete Oluştur</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="form-body">

    <div class="form-container">

        <h2 class="form-title">📝 Reçete Oluştur</h2>

        <?php if (!empty($message)): ?>
            <div class="auth-message <?php echo strpos($message, 'Stok') !== false ? 'error' : 'success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" class="form-box">

            <select name="hasta_id" required>
                <option value="">Hasta seçiniz: </option>
                <?php while ($hasta = mysqli_fetch_assoc($hastaResult)) { ?>
                    <option value="<?php echo $hasta['hasta_id']; ?>">
                        <?php echo $hasta['hasta_isim'] . " " . $hasta['hasta_soyisim']; ?>
                    </option>
                <?php } ?>
            </select>

            <select name="ilac_id" required>
                <option value="">İlaç seçiniz: </option>
                <?php while ($ilac = mysqli_fetch_assoc($ilacResult)) { ?>
                    <option value="<?php echo $ilac['ilac_id']; ?>">
                        <?php echo $ilac['ilac_adi']; ?>
                    </option>
                <?php } ?>
            </select>

            <input type="number" name="adet" required min="1" placeholder="İlaç miktarı: ">

            <button type="submit" name="ekle" class="btn-primary">Reçete Oluştur</button>
        </form>

        <a href="../dashboard.php" class="back-link">← Geri</a>
    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

</body>
</html>
