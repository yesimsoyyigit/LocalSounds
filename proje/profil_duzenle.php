<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. KULLANICI OTURUM KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. KULLANICI BİLGİLERİNİ ÇEKME
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 5. GÜNCELLEME İŞLEMİ
$basari_mesaji = "";
$hata_mesaji = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = trim($_POST['ad_soyad']);
    $email = trim($_POST['email']);
    $sehir = trim($_POST['sehir']);

    $sql_update = "UPDATE users SET ad_soyad = ?, email = ?, sehir = ? WHERE id = ?";
    $stmt_update = $pdo->prepare($sql_update);

    if ($stmt_update->execute([$ad_soyad, $email, $sehir, $user_id])) {
        $basari_mesaji = "Profiliniz başarıyla güncellendi!";
        $_SESSION['ad_soyad'] = $ad_soyad;
        // Güncel veriyi tekrar çekelim ki formda görünsün
        $user['ad_soyad'] = $ad_soyad;
        $user['email'] = $email;
        $user['sehir'] = $sehir;
    } else {
        $hata_mesaji = "Bir hata oluştu. Lütfen tekrar deneyin.";
    }
}

// 6. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Profil Düzenle</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            
            <div style="width: 100%; max-width: 600px; margin: 0 auto;">
                
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em; border: 1px solid #eee;">
                    
                    <div style="text-align: center; margin-bottom: 2em;">
                        <h2 style="color: #3d4449; font-weight: 800; border: none; margin: 0;">PROFİL BİLGİLERİ</h2>
                        <hr style="width: 50px; border-bottom: 3px solid #f56a6a; margin: 1em auto;" />
                    </div>

                    <?php if ($basari_mesaji): ?>
                        <div style="background: #f0fdf4; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #bbf7d0;">
                            <i class="icon solid fa-check-circle"></i> <?php echo $basari_mesaji; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($hata_mesaji): ?>
                        <div style="background: #fff5f5; color: #f56a6a; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #fecaca;">
                            <i class="icon solid fa-exclamation-triangle"></i> <?php echo $hata_mesaji; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="row gtr-uniform">
                            <div class="col-12">
                                <label for="ad_soyad" style="color: #3d4449; font-weight: bold;">Ad Soyad:</label>
                                <input type="text" name="ad_soyad" id="ad_soyad" value="<?php echo htmlspecialchars($user['ad_soyad'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="col-12">
                                <label for="email" style="color: #3d4449; font-weight: bold;">E-posta:</label>
                                <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="sehir" style="color: #3d4449; font-weight: bold;">Yaşadığınız Şehir:</label>
                                <input type="text" name="sehir" id="sehir" value="<?php echo htmlspecialchars($user['sehir'] ?? ''); ?>">
                            </div>

                            <div class="col-12">
                                <ul class="actions stacked">
                                    <li>
                                        <input type="submit" value="DEĞİŞİKLİKLERİ KAYDET" class="primary fit" 
                                               style="background-color: #3d4449; border-color: #3d4449; height: 3.5em; font-weight: 700;" />
                                    </li>
                                </ul>
                            </div>

                            <div class="col-12" style="text-align: center;">
                                <a href="profil.php" class="button small">Profil Sayfasına Geri Dön</a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

<?php 
// 7. NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>