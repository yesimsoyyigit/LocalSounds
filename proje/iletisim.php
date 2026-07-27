<?php
session_start(); // OTURUMU BAŞLATTIK (Kritik: user_id'yi almak için şart)
// 1. VERİTABANI BAĞLANTISI VE YAN MENÜ İÇİN VERİ ÇEKME
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// Yan menüdeki döngü hata vermesin diye afet türlerini çekiyoruz
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 2. FORM GÖNDERME İŞLEMİ
$thank_you_message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ad = $_POST['ad'];
    $email = $_POST['email'];
    $mesaj = $_POST['mesaj'];
    
    // OTURUMDAKİ KULLANICI ID'SİNİ ALIYORUZ
    // Eğer kullanıcı giriş yapmamışsa NULL bırakabiliriz (veya girişe zorlayabilirsin)
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    // SORGUDI GÜNCELLEDİK: user_id SÜTUNUNU DA EKLİYORUZ
    $query = "INSERT INTO iletisim_mesajlari (user_id, ad, email, mesaj, durum, tarih) VALUES (?, ?, ?, ?, 'Beklemede', NOW())";
    $stmt = $pdo->prepare($query);
    
    if($stmt->execute([$user_id, $ad, $email, $mesaj])) {
        $thank_you_message = "Mesajınız başarıyla gönderildi. Mesajlarım sayfasından takip edebilirsiniz.";
    }
}

// 3. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner">

        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / İletişim</a>
        </header>

        <section>
            <header class="main">
                <h1 style="color: #800000;">Bizimle İletişime Geçin</h1>
            </header>

            <?php if (!empty($thank_you_message)): ?>
                <div class="box" style="background-color: #f0fdf4; color: #166534; border-color: #bbf7d0;">
                    <strong><i class="icon solid fa-check-circle"></i> Başarılı!</strong> <?php echo $thank_you_message; ?>
                </div>
            <?php endif; ?>

            <div class="row gtr-200">
                <div class="col-6 col-12-medium">
                    <div class="box">
                        <h3>Mesaj Gönderin</h3>
                        <form method="post" action="iletisim.php">
                            <div class="row gtr-uniform">
                                <div class="col-12">
                                    <label for="ad">Adınız:</label>
                                    <input type="text" name="ad" id="ad" value="<?= isset($_SESSION['ad_soyad']) ? $_SESSION['ad_soyad'] : '' ?>" placeholder="Ad Soyad" required />
                                </div>
                                <div class="col-12">
                                    <label for="email">E-posta Adresiniz:</label>
                                    <input type="email" name="email" id="email" placeholder="eposta@adresiniz.com" required />
                                </div>
                                <div class="col-12">
                                    <label for="mesaj">Mesajınız:</label>
                                    <textarea name="mesaj" id="mesaj" placeholder="Mesajınızı buraya yazınız..." rows="6" required></textarea>
                                </div>
                                <div class="col-12">
                                    <ul class="actions">
                                        <li><input type="submit" value="Gönder" class="primary" style="background-color: #800000; border-color: #800000;" /></li>
                                        <li><input type="reset" value="Temizle" /></li>
                                    </ul>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-6 col-12-medium">
                    <div class="box">
                        <h3>İletişim Bilgileri</h3>
                        <ul class="contact">
                            <li class="icon solid fa-phone" style="color: #800000;"> 054********</li>
                            <li class="icon solid fa-envelope" style="color: #800000;"> <a href="mailto:ysyyt@gmail.com">ysyyt@gmail.com</a></li>
                            <li class="icon solid fa-home" style="color: #800000;"> Bartın Üniversitesi, Bartın, Türkiye</li>
                        </ul>

                        <hr class="major" />

                        <h3>Bizi Takip Edin</h3>
                        <ul class="icons">
                            <li><a href="#" class="icon brands fa-instagram" style="color: #E1306C;"><span class="label">Instagram</span> Instagram</a></li>
                            <li><a href="#" class="icon brands fa-linkedin-in" style="color: #0077B5;"><span class="label">LinkedIn</span> LinkedIn</a></li>
                            <li><a href="#" class="icon brands fa-facebook-f" style="color: #1877F2;"><span class="label">Facebook</span> Facebook</a></li>
                            <li><a href="#" class="icon brands fa-youtube" style="color: #FF0000;"><span class="label">YouTube</span> YouTube</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

    </div>
</div>

<?php 
// 4. NAVBAR DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>

</body>
</html>