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

// 4. ŞİFRE GÜNCELLEME İŞLEMİ
$basari_mesaji = "";
$hata_mesaji = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eski_sifre = trim($_POST['eski_sifre']);
    $yeni_sifre = trim($_POST['yeni_sifre']);
    $yeni_sifre_tekrar = trim($_POST['yeni_sifre_tekrar']);

    if (!empty($eski_sifre) && !empty($yeni_sifre) && !empty($yeni_sifre_tekrar)) {
        
        // --- GÜÇLÜ ŞİFRE KONTROLÜ (PHP TARAFI) ---
        $uppercase = preg_match('@[A-Z]@', $yeni_sifre);
        $lowercase = preg_match('@[a-z]@', $yeni_sifre);
        $number    = preg_match('@[0-9]@', $yeni_sifre);

        if ($yeni_sifre !== $yeni_sifre_tekrar) {
            $hata_mesaji = "Yeni şifreler birbiriyle eşleşmiyor.";
        } elseif (!$uppercase || !$lowercase || !$number || strlen($yeni_sifre) < 8) {
            $hata_mesaji = "Yeni şifre en az 8 karakter olmalı; büyük harf, küçük harf ve rakam içermelidir.";
        } else {
            try {
                // Mevcut şifreyi kontrol et
                $query = "SELECT sifre FROM users WHERE id = :user_id";
                $stmt = $pdo->prepare($query);
                $stmt->execute(['user_id' => $user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                if (password_verify($eski_sifre, $user['sifre'])) {
                    // Yeni şifreyi hashle ve güncelle
                    $hashed_password = password_hash($yeni_sifre, PASSWORD_BCRYPT);
                    $update_query = "UPDATE users SET sifre = :yeni_sifre WHERE id = :user_id";
                    $update_stmt = $pdo->prepare($update_query);
                    $update_stmt->execute(['yeni_sifre' => $hashed_password, 'user_id' => $user_id]);

                    $basari_mesaji = "Şifreniz başarıyla güncellendi.";
                } else {
                    $hata_mesaji = "Eski şifreniz hatalı.";
                }
            } catch (PDOException $e) {
                $hata_mesaji = "Bir hata oluştu: " . $e->getMessage();
            }
        }
    } else {
        $hata_mesaji = "Lütfen tüm alanları doldurunuz.";
    }
}

// 5. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Güvenlik Ayarları</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            <div style="width: 100%; max-width: 500px; margin: 0 auto;">
                
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em; border: 1px solid #eee;">
                    
                    <div style="text-align: center; margin-bottom: 2em;">
                        <h2 style="color: #3d4449; font-weight: 800; border: none; margin: 0;">ŞİFRE DEĞİŞTİR</h2>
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
                                <label for="eski_sifre">Mevcut Şifre:</label>
                                <input type="password" id="eski_sifre" name="eski_sifre" placeholder="Eski şifrenizi girin" required />
                            </div>
                            <div class="col-12">
                                <label for="yeni_sifre">Yeni Şifre:</label>
                                <input type="password" id="yeni_sifre" name="yeni_sifre" placeholder="Güçlü bir şifre belirleyin" required />
                                <div id="pass-hints" style="font-size: 0.75em; margin-top: 5px; color: #7f888f;">
                                    <span id="len" class="icon solid fa-circle"> 8+ Karakter</span> | 
                                    <span id="upper" class="icon solid fa-circle"> Büyük Harf</span> | 
                                    <span id="lower" class="icon solid fa-circle"> Küçük Harf</span> | 
                                    <span id="num" class="icon solid fa-circle"> Rakam</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="yeni_sifre_tekrar">Yeni Şifre (Tekrar):</label>
                                <input type="password" id="yeni_sifre_tekrar" name="yeni_sifre_tekrar" placeholder="Yeni şifreyi tekrar yazın" required />
                            </div>
                            <div class="col-12">
                                <ul class="actions stacked">
                                    <li>
                                        <input type="submit" value="ŞİFREYİ GÜNCELLE" class="primary fit" 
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
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    
    <script>
    $(document).ready(function() {
        $('#yeni_sifre').on('keyup', function() {
            var pass = $(this).val();
            
            // Uzunluk (8+)
            if (pass.length >= 8) { $('#len').css('color', '#28a745'); } else { $('#len').css('color', '#7f888f'); }
            // Büyük harf
            if (/[A-Z]/.test(pass)) { $('#upper').css('color', '#28a745'); } else { $('#upper').css('color', '#7f888f'); }
            // Küçük harf
            if (/[a-z]/.test(pass)) { $('#lower').css('color', '#28a745'); } else { $('#lower').css('color', '#7f888f'); }
            // Rakam
            if (/[0-9]/.test(pass)) { $('#num').css('color', '#28a745'); } else { $('#num').css('color', '#7f888f'); }
        });
    });
    </script>

    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>