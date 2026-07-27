<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 1. KULLANICI KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. YAN MENÜ (SIDEBAR) HATASI ÖNLEME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. VERİ ÇEKME
if (isset($_GET['id'])) {
    $yerel_ses_id = $_GET['id'];
    $query = "SELECT * FROM yerel_sesler WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $yerel_ses_id, 'user_id' => $user_id]);
    $yerel_ses = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$yerel_ses) {
        die("Yetkisiz erişim veya kayıt bulunamadı.");
    }
}

// 4. GÜNCELLEME İŞLEMİ
$mesaj = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baslik = $_POST['baslik'];
    $icerik = $_POST['icerik'];

    $update_query = "UPDATE yerel_sesler SET baslik = :baslik, icerik = :icerik, durum = 'bekliyor' WHERE id = :id AND user_id = :user_id";
    $update_stmt = $pdo->prepare($update_query);
    $update_stmt->execute([
        'baslik' => $baslik,
        'icerik' => $icerik,
        'id' => $yerel_ses_id,
        'user_id' => $user_id
    ]);

    $mesaj = "Güncelleme başarılı! Onay için yönlendiriliyorsunuz...";
    header("Refresh: 2; url=profil.php");
}

include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        <header id="header">
            <a href="profil.php" class="logo"><strong>AFET PORTALI</strong> / Yazıyı Düzenle</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center; padding: 2em 0;">
            <div style="width: 100%; max-width: 700px; margin: 0 auto;">
                <div class="box" style="background: #fff; border-radius: 8px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); padding: 3em 2em;">
                    
                    <h2 style="color: #800000; text-align: center;">Yazıyı Düzenle</h2>

                    <?php if ($mesaj): ?>
                        <div class="box" style="background-color: #f0fdf4; color: #166534; text-align: center;">
                            <?= $mesaj ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row gtr-uniform">
                            <div class="col-12">
                                <label for="baslik">Başlık:</label>
                                <input type="text" name="baslik" id="baslik" value="<?= htmlspecialchars($yerel_ses['baslik']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="icerik">İçerik:</label>
                                <textarea name="icerik" id="icerik" rows="8" required><?= htmlspecialchars($yerel_ses['icerik']); ?></textarea>
                            </div>
                            <div class="col-12">
                                <ul class="actions fit">
                                    <li><input type="submit" value="Değişiklikleri Kaydet" class="primary fit" style="background-color: #800000;"></li>
                                    <li><a href="profil.php" class="button fit">İptal</a></li>
                                </ul>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
//  NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>
    </div>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>