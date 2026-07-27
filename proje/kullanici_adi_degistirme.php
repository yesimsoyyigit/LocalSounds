<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. KULLANICI GİRİŞ KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. GÜNCELLEME İŞLEMİ
$basari_mesaji = "";
$hata_mesaji = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $yeni_kullanici_adi = trim($_POST['yeni_kullanici_adi']);

    if (!empty($yeni_kullanici_adi)) {
        try {
            $query = "UPDATE users SET ad_soyad = :yeni_kullanici_adi WHERE id = :user_id";
            $stmt = $pdo->prepare($query);
            $stmt->execute(['yeni_kullanici_adi' => $yeni_kullanici_adi, 'user_id' => $user_id]);

            // Oturumdaki bilgiyi güncelle (navbar'da ad görünüyorsa güncel kalsın)
            $_SESSION['ad_soyad'] = $yeni_kullanici_adi; 

            $basari_mesaji = "Adınız başarıyla güncellendi.";
        } catch (PDOException $e) {
            $hata_mesaji = "Bir hata oluştu: " . $e->getMessage();
        }
    } else {
        $hata_mesaji = "Ad Soyad alanı boş bırakılamaz.";
    }
}

// 5. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Kullanıcı Ayarları</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            
            <div style="width: 100%; max-width: 500px; margin: 0 auto;">
                
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em; border: 1px solid #eee;">
                    
                    <div style="text-align: center; margin-bottom: 2em;">
                        <h2 style="color: #3d4449; font-weight: 800; border: none; margin: 0;">AD SOYAD DEĞİŞTİR</h2>
                        <hr style="width: 50px; border-bottom: 3px solid #f56a6a; margin: 1em auto;" />
                    </div>

                    <?php if ($basari_mesaji): ?>
                        <div style="background: #f0fdf4; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #bbf7d0;">
                            <i class="icon solid fa-check-circle"></i> <?php echo htmlspecialchars($basari_mesaji); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($hata_mesaji): ?>
                        <div style="background: #fff5f5; color: #f56a6a; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; border: 1px solid #fecaca;">
                            <i class="icon solid fa-exclamation-triangle"></i> <?php echo htmlspecialchars($hata_mesaji); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <div class="row gtr-uniform">
                            <div class="col-12">
                                <label for="yeni_kullanici_adi" style="color: #3d4449; font-weight: bold;">Yeni İsim:</label>
                                <input type="text" id="yeni_kullanici_adi" name="yeni_kullanici_adi" placeholder="Yeni adınızı yazın..." required />
                            </div>
                            <div class="col-12">
                                <ul class="actions stacked">
                                    <li>
                                        <input type="submit" value="GÜNCELLE" class="primary fit" 
                                               style="background-color: #3d4449; border-color: #3d4449; height: 3.5em; font-weight: 700;" />
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12" style="text-align: center;">
                                <a href="profil.php" class="button small">Profile Geri Dön</a>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

<?php 
// 6. NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>