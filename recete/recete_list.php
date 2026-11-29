<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$where = "";

if (isset($_GET["hasta_id"])) {
    $id = $_GET["hasta_id"];
    $where = "WHERE r.hasta_id = $id";
}

$sql = "SELECT r.*, 
               h.hasta_isim, h.hasta_soyisim,
               i.ilac_adi, i.fiyat
        FROM receteler r
        JOIN hastalar h ON r.hasta_id = h.hasta_id
        JOIN ilaclar i ON r.ilac_id = i.ilac_id
        $where
        ORDER BY r.recete_id ASC";

$result = mysqli_query($connect, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reçete Listesi</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="list-body">
    <div class="list-container">
        <h2 class="list-title">📄 Reçete Listesi</h2>

        <!-- SEARCH BAR -->
        <input type="text" id="searchInput" class="search-bar" placeholder="İlaç adı veya fiyat ara...">

        <table class="table">
            <tr>
                <th>Reçete ID</th>
                <th>İsim Soyisim</th>
                <th>İlaç Adı</th>
                <th>İlaç Adedi</th>
                <th>Tarih ve saat bilgileri</th>
                <th>Toplam Fiyat</th>
                <th>PDF</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row["recete_id"]; ?></td>
                    <td><?php echo $row["hasta_isim"] . " " . $row["hasta_soyisim"]; ?></td>
                    <td><?php echo $row["ilac_adi"]; ?></td>
                    <td><?php echo $row["adet"]; ?></td>
                    <td><?php echo $row["tarih"]; ?></td>
                    <td><?php echo $row["birim_fiyat"] * $row["adet"]; ?> TL</td>
                    <td>
                        <a class="btn-pdf" href="recete_pdf.php?id=<?php echo $row['recete_id']; ?>" target="_blank">
                            PDF Oluştur
                        </a>
                    </td>

                </tr>
            <?php } ?>
        </table>

        <br>
        <?php if (isset($_GET["hasta_id"])): ?>
            <a class="back-btn" href="../hasta/hasta_list.php">← Geri</a>
        <?php else: ?>
            <a class="back-btn" href="../dashboard.php">← Geri</a>
        <?php endif; ?>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="../assets/script.js"></script>

</body>

</html>