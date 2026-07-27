<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. KULLANICI GİRİŞ KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit();
}

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. NOT EKLEME İŞLEMİ
$islem_basarili = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $sehir_id = $_POST['sehir_id'];
    $plan_id = $_POST['plan_id'];
    $notlar = trim($_POST['notlar']);

    if (!empty($notlar)) {
        $query = "INSERT INTO notlar (user_id, sehir_id, plan_id, notlar) VALUES (:user_id, :sehir_id, :plan_id, :notlar)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            'user_id' => $user_id,
            'sehir_id' => $sehir_id,
            'plan_id' => $plan_id,
            'notlar' => $notlar
        ]);
        
        $islem_basarili = true;
        // Not eklendikten sonra profil sayfasına veya geldiği şehre yönlendiriyoruz
        header("Refresh: 2; url=profil.php"); 
    }
}

// 5. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        
        <header id="header">
            <a href="index.php" class="logo"><strong>AFET PORTALI</strong> / Not İşlemi</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
            <div style="text-align: center; max-width: 500px;">
                
                <?php if ($islem_basarili): ?>
                    <div class="box" style="border-color: #28a745; background: #f0fdf4;">
                        <i class="icon solid fa-check-circle" style="font-size: 3em; color: #28a745; margin-bottom: 0.5em;"></i>
                        <h2 style="color: #28a745;">Notunuz Kaydedildi!</h2>
                        <p>Notunuz başarıyla afet planınıza eklendi. Profil sayfanıza yönlendiriliyorsunuz...</p>
                        <ul class="actions stacked">
                            <li><a href="profil.php" class="button primary fit">Hemen Git</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="box" style="border-color: #f56a6a; background: #fff5f5;">
                        <i class="icon solid fa-exclamation-triangle" style="font-size: 3em; color: #f56a6a; margin-bottom: 0.5em;"></i>
                        <h2 style="color: #f56a6a;">Hata Oluştu</h2>
                        <p>Not içeriği boş olamaz veya bir bağlantı sorunu oluştu.</p>
                        <ul class="actions stacked">
                            <li><a href="javascript:history.back()" class="button fit">Geri Dön ve Tekrar Dene</a></li>
                        </ul>
                    </div>
                <?php endif; ?>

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