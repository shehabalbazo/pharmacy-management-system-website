<?php
include("database/connectDB.php");
session_start();

$savedEmail = "";
$savedPassword = "";

if (isset($_COOKIE["saved_email"])) {
    $savedEmail = $_COOKIE["saved_email"];
}

if (isset($_COOKIE["saved_password"])) {
    $savedPassword = $_COOKIE["saved_password"];
}

$message = "";

if (isset($_POST["giris"])) {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM kullanıcılar WHERE email='$email'";
    $result = mysqli_query($connect, $sql);

    if (mysqli_num_rows($result) == 1) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user["sifre"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["isim"];
            $_SESSION["email"] = $user["email"];

            if (isset($_POST["remember"])) {

                setcookie("saved_email", $email, time() + (7 * 24 * 60 * 60));
                setcookie("saved_password", $password, time() + (7 * 24 * 60 * 60));
            } else {

                setcookie("saved_email", "", time() - 3600);
                setcookie("saved_password", "", time() - 3600);
            }

            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Yanlış şifre!";
        }
    } else {
        $message = "Bu mail'e ait hesap bulunamadı!";
    }

    $msgClass = "";

    if ($message == "Yanlış şifre!" || $message == "Bu mail'e ait hesap bulunamadı!") {
        $msgClass = "error";
    } else if (!empty($message)) {
        $msgClass = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <title>Giriş Yap</title>
    <link rel="stylesheet" href="assets/style.css">
    <link rel="icon" href="assets/photos/lg.jpg">
</head>

<body class="auth-body">
    <div class="auth-wrapper">
        <div class="auth-box">

            <h2>Giriş Ekranı</h2>
            <p>Devam etmek için lütfen giriş yapınız.</p>

            <?php if (!empty($message)): ?>
                <div class="auth-message <?php echo $msgClass; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Email" value="<?php echo $savedEmail; ?>" required>

                <div class="password-box">
                    <input type="password" id="password" name="password" placeholder="Şifre" value="<?php echo $savedPassword; ?>" required>
                    <span id="togglePassword" class="toggle-eye">🔒</span>
                </div>

                <div class="auth-remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label>Beni Hatırla</label>
                </div>

                <button type="submit" name="giris">Giriş Yap</button>
            </form>

            <div class="auth-extra">
                Hesabın yok mu?
                <a href="register.php">Kayıt Ol</a>
            </div>

        </div>
    </div>

    <footer class="footer">
        © 2025 Eczane Yönetim Sistemi
    </footer>

    <script src="assets/script.js"></script>
</body>

</html>