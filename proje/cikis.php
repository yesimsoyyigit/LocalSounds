<?php
session_start();
session_destroy(); // Tüm oturum verilerini sil
header("Location: giris.php"); // Giriş sayfasına yönlendir
exit;
?>
