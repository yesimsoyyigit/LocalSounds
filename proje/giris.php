<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. GİRİŞ İŞLEMİ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email = ?"; 
    $stmt = $pdo->prepare($query);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['sifre'])) {
        // Oturum Bilgilerini Tanımla
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['profil']; 
        $_SESSION['ad_soyad'] = $user['ad_soyad'];

        if ($user['profil'] === 'admin') {
            // ADMIN YETKİSİNİ SET ET
            $_SESSION['admin_logged_in'] = true;
            // Admin paneline yönlendir (Klasör yoluna dikkat: /proje/)
            header("Location: /InternetTabanli/proje/admin_panel.php");
        } else {
            // Normal kullanıcıyı ana sayfaya yönlendir
            header("Location: /InternetTabanli/index.php");
        }
        exit();
    } else {
        $error_message = "E-posta veya şifre hatalı!";
    }
}

// 4. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Giriş</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            <div style="width: 100%; max-width: 450px; margin: 0 auto;">
                
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em; border: 1px solid #eee;">
                    
                    <div style="text-align: center; margin-bottom: 2em;">
                        <h2 style="color: #3d4449; font-weight: 800; border: none; margin: 0; padding: 0;">GİRİŞ YAP</h2>
                        <hr style="width: 50px; border-bottom: 3px solid #f56a6a; margin: 1em auto;" />
                    </div>

                    <?php if (isset($error_message)): ?>
                        <div style="background: #fff5f5; color: #f56a6a; padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; font-size: 0.9em; border: 1px solid #fecaca;">
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="giris.php">
                        <div class="row gtr-uniform">
                            <div class="col-12">
                                <input type="email" name="email" id="email" placeholder="E-posta Adresiniz" required />
                            </div>
                            <div class="col-12">
                                <input type="password" name="password" id="password" placeholder="Şifreniz" required />
                            </div>
                            <div class="col-12">
                                <ul class="actions stacked">
                                    <li>
                                        <input type="submit" value="OTURUM AÇ" class="primary fit" 
                                               style="background-color: #3d4449; border-color: #3d4449; height: 3.5em; font-weight: 700;" />
                                    </li>
                                </ul>
                            </div>
                            <div class="col-12" style="text-align: center; margin-top: 10px;">
                                <p style="font-size: 0.9em; color: #7f888f;">
                                    Hesabınız yok mu? <a href="/InternetTabanli/proje/kayit.php" style="color: #f56a6a; font-weight: bold; text-decoration: none; border-bottom: 1px dotted #f56a6a;">Yeni Hesap Oluştur</a>
                                </p>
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
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>