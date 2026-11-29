<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$result = mysqli_query($connect, "SELECT * FROM hastalar ORDER BY hasta_id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Hasta Listesi</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/photos/lg.jpg">
</head>

<body class="list-body">
    <div class="list-container">
        <h2 class="list-title">🧑‍⚕️ Hasta Listesi</h2>

        <!-- SEARCH BAR -->
        <input type="text" id="searchInput" class="search-bar" placeholder="İlaç adı veya fiyat ara...">

        <table class="table">
            <tr>
                <th>ID</th>
                <th>İsim</th>
                <th>Soyisim</th>
                <th>Telefon</th>
                <th>Reçeteler</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['hasta_id']; ?></td>
                    <td><?php echo $row['hasta_isim']; ?></td>
                    <td><?php echo $row['hasta_soyisim']; ?></td>
                    <td><?php echo $row['telefon']; ?></td>
                    <td>
                        <a class="btn-list" href="../recete/recete_list.php?hasta_id=<?php echo $row['hasta_id']; ?>">
                            Reçetelerini Gör
                        </a>
                    </td>

                </tr>

            <?php } ?>
        </table>

        <br>
        <a class="back-btn" href="../dashboard.php">← Geri</a>

    </div>

    <footer class="footer" style="color: black;">
        © 2025 Eczane Yönetim Sistemi
    </footer>


    <script src="../assets/script.js"></script>

</body>

</html>