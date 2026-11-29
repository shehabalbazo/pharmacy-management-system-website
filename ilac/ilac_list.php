<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$result = mysqli_query($connect, "SELECT * FROM ilaclar WHERE durum = 1 ORDER BY ilac_id ASC");
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>İlaç Listesi</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="list-body">
    <div class="list-container">
        <h2 class="list-title">📦 İlaç Listesi</h2>

        <!-- SEARCH BAR -->
        <input type="text" id="searchInput" class="search-bar" placeholder="İlaç adı veya fiyat ara...">

        <table class="table">
            <tr>
                <th>ID</th>
                <th>İlaç Adı</th>
                <th>Fiyat</th>
                <th>Stok</th>
                <th>İşlemler</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['ilac_id']; ?></td>
                    <td><?php echo $row['ilac_adi']; ?></td>
                    <td><?php echo $row['fiyat']; ?> TL</td>
                    <td><?php echo $row['stok']; ?></td>
                    <td>
                        <a class="btn-edit" href="ilac_guncelle.php?id=<?php echo $row['ilac_id']; ?>">Güncelle</a>
                        <a class="btn-delete"
                            href="ilac_sil.php?id=<?php echo $row['ilac_id']; ?>"
                            onclick="return confirm('Bu ilacı silmek istiyor musunuz?');">
                            Sil
                        </a>
                    </td>
                </tr>
            <?php } ?>

        </table>

        <a class="back-btn" href="../dashboard.php">← Geri</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="../assets/script.js"></script>

</body>

</html>
