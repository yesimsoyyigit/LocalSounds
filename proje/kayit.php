<?php
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. KAYIT İŞLEMİ
$success_message = "";
$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = trim($_POST['ad_soyad']);
    $email = trim($_POST['email']);
    $sifre = $_POST['sifre'];

    // --- ŞİFRE GÜÇLÜLÜK KONTROLÜ (PHP TARAFI) ---
    $uppercase = preg_match('@[A-Z]@', $sifre);
    $lowercase = preg_match('@[a-z]@', $sifre);
    $number    = preg_match('@[0-9]@', $sifre);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Geçerli bir e-posta adresi giriniz.";
    } elseif (!$uppercase || !$lowercase || !$number || strlen($sifre) < 8) {
        $error_message = "Şifre en az 8 karakter uzunluğunda olmalı, büyük harf, küçük harf ve rakam içermelidir.";
    } else {
        $hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (ad_soyad, email, sifre) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$ad_soyad, $email, $hashed_sifre])) {
            $success_message = "Kayıt başarılı! Giriş yapabilirsiniz.";
        } else {
            $error_message = "Bu e-posta adresi zaten kayıtlı olabilir.";
        }
    }
}

// 4. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Kayıt Ol</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            
            <div style="width: 100%; max-width: 500px; margin: 0 auto;">
                
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em; border: 1px solid #eee;">
                    
                    <div style="text-align: center; margin-bottom: 2em;">
                        <h2 style="color: #3d4449; font-weight: 800; border: none; margin: 0; padding: 0;">YENİ HESAP</h2>
                        <hr style="width: 50px; border-bottom: 3px solid #f56a6a; margin: 1em auto;" />
                    </div>

                    <?php if (!empty($success_message)): ?>
                        <div style="background: #f0fdf4; color: #166534; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 0.9em; border: 1px solid #bbf7d0;">
                            <i class="icon solid fa-check-circle"></i> <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($error_message)): ?>
                        <div style="background: #fff5f5; color: #f56a6a; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 0.9em; border: 1px solid #fecaca;">
                            <i class="icon solid fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" id="registerForm">
                        <div class="row gtr-uniform">
                            <div class="col-12">
                                <label for="ad_soyad">Ad Soyad:</label>
                                <input type="text" name="ad_soyad" id="ad_soyad" placeholder="Adınız ve Soyadınız" required />
                            </div>
                            <div class="col-12">
                                <label for="email">E-posta:</label>
                                <input type="email" name="email" id="email" placeholder="eposta@adresiniz.com" required />
                            </div>
                            <div class="col-12">
                                <label for="sifre">Şifre:</label>
                                <input type="password" name="sifre" id="sifre" placeholder="Güçlü bir şifre belirleyin" required />
                                <div id="pass-hints" style="font-size: 0.75em; margin-top: 5px; color: #7f888f;">
                                    <span id="len" class="icon solid fa-circle"> 8+ Karakter</span> | 
                                    <span id="upper" class="icon solid fa-circle"> Büyük Harf</span> | 
                                    <span id="lower" class="icon solid fa-circle"> Küçük Harf</span> | 
                                    <span id="num" class="icon solid fa-circle"> Rakam</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <ul class="actions stacked">
                                    <li>
                                        <input type="submit" value="HESAP OLUŞTUR" class="primary fit" 
                                               style="background-color: #3d4449; border-color: #3d4449; height: 3.5em; font-weight: 700;" />
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12" style="text-align: center; margin-top: 10px;">
                                <p style="font-size: 0.9em; color: #7f888f;">
                                    Zaten hesabınız var mı? <a href="/InternetTabanli/proje/giris.php" style="color: #f56a6a; font-weight: bold; text-decoration: none; border-bottom: 1px dotted #f56a6a;">Giriş Yap</a>
                                </p>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

<script src="/InternetTabanli/assets/js/jquery.min.js"></script>

<script>
$(document).ready(function() {
    $('#sifre').on('keyup', function() {
        var pass = $(this).val();
        
        // Uzunluk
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