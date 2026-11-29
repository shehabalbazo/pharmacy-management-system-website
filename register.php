<?php
include("database/connectDB.php");
session_start();

$message = "";

if (isset($_POST["kayit"])) {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $check = mysqli_query($connect, "SELECT * FROM kullanıcılar WHERE email='$email'");

    if (mysqli_num_rows($check) > 0) {
        $message = "Bu e-posta ile hesap bulunmaktadır!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO kullanıcılar (isim, sifre, email) VALUES ('$username', '$hashedPassword', '$email')";
        mysqli_query($connect, $sql);
        $message = "Kayıt başarılı! Şimdi giriş yapabilirsiniz.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Kayıt Ol</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="assets/photos/lg.jpg">
</head>

<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-box">

            <h2>Hesap Oluştur</h2>
            <p>Lütfen bilgilerinizi doldurun.</p>

            <?php if (!empty($message)): ?>
                <div class="auth-message <?php echo strpos($message, 'başarılı') !== false ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="text" name="username" placeholder="Kullanıcı Adı" required>

                <input type="email" name="email" placeholder="Email" required> 

                <input type="password" id="password" name="password" placeholder="Şifre" required>

                <button type="submit" name="kayit">Kayıt Ol</button>

            </form>

            <div class="auth-extra">
                Hesabın mı var?
                <a href="login.php">Giriş Yap</a>
            </div>

        </div>
    </div>

    <footer class="footer">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="assets/script.js"></script>
</body>

</html>