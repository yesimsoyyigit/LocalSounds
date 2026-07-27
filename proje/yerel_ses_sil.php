<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 1. KONTROLLER
if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. YAN MENÜ VERİSİ
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. KAYIT KONTROLÜ
if (isset($_GET['id'])) {
    $yerel_ses_id = $_GET['id'];
    $query = "SELECT baslik FROM yerel_sesler WHERE id = :id AND user_id = :user_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['id' => $yerel_ses_id, 'user_id' => $user_id]);
    $yerel_ses = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$yerel_ses) { die("Kayıt bulunamadı."); }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $delete_query = "DELETE FROM yerel_sesler WHERE id = :id AND user_id = :user_id";
        $delete_stmt = $pdo->prepare($delete_query);
        $delete_stmt->execute(['id' => $yerel_ses_id, 'user_id' => $user_id]);

        $mesaj = "Yazı kalıcı olarak silindi. Yönlendiriliyorsunuz...";
        header("Refresh: 2; url=profil.php");
    }
}

include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner" style="display: flex; flex-direction: column; min-height: 100vh;">
        <header id="header">
            <a href="profil.php" class="logo"><strong>AFET PORTALI</strong> / Yazıyı Sil</a>
        </header>

        <div style="flex: 1; display: flex; align-items: center; justify-content: center;">
            <div style="width: 100%; max-width: 500px; text-align: center;">
                <div class="box" style="border: 2px solid #f56a6a;">
                    <i class="icon solid fa-trash-alt" style="font-size: 3em; color: #f56a6a; margin-bottom: 0.5em;"></i>
                    <h2 style="color: #3d4449;">Emin misiniz?</h2>
                    <p>"<strong><?= htmlspecialchars($yerel_ses['baslik']) ?></strong>" başlıklı yazınız kalıcı olarak silinecektir.</p>
                    
                    <?php if (isset($mesaj)): ?>
                        <div class="box" style="background-color: #fff5f5; color: #f56a6a;"><?= $mesaj ?></div>
                    <?php else: ?>
                        <form action="" method="POST">
                            <ul class="actions stacked">
                                <li><input type="submit" value="Evet, Kalıcı Olarak Sil" class="primary fit" style="background-color: #f56a6a; border-color: #f56a6a;"></li>
                                <li><a href="profil.php" class="button fit">Vazgeç, Geri Dön</a></li>
                            </ul>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
// NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>
    </div>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>