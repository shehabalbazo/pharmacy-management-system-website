<?php
session_start();
include("../database/connectDB.php");

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

mysqli_query($connect, "UPDATE ilaclar SET durum = 0 WHERE ilac_id=$id");

header("Location: ilac_list.php");  
exit;
?>  