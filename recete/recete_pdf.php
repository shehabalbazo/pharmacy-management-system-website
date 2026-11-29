<?php
include("../database/connectDB.php");
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET["id"])) {
    exit("Reçete bulunamadı!");
}

$id = $_GET["id"];

$sql = "SELECT r.*, h.hasta_isim, h.hasta_soyisim, i.ilac_adi
        FROM receteler r
        JOIN hastalar h ON r.hasta_id = h.hasta_id
        JOIN ilaclar i ON r.ilac_id = i.ilac_id
        WHERE r.recete_id = $id";

$row = mysqli_fetch_assoc(mysqli_query($connect, $sql));
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Reçete PDF</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/pdflg.jpg">
</head>

<body class="pdf-body">

<a href="#" id="btnPrint" class="pdf-btn">Yazdır / PDF Kaydet</a>

<div class="pdf-container">
    <h2>📝 Reçete Bilgileri</h2>

    <p><b>Reçete ID:</b> <?php echo $row["recete_id"]; ?></p>
    <p><b>Hasta:</b> <?php echo $row["hasta_isim"] . " " . $row["hasta_soyisim"]; ?></p>
    <p><b>İlaç:</b> <?php echo $row["ilac_adi"]; ?></p>
    <p><b>Adet:</b> <?php echo $row["adet"]; ?></p>
    <p><b>Tarih:</b> <?php echo $row["tarih"]; ?></p>
    <p><b>Toplam:</b> <?php echo $row["birim_fiyat"] * $row["adet"]; ?> TL</p>
</div>

<script src="../assets/script.js"></script>

</body>
</html>
