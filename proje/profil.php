<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. ERİŞİM KONTROLLERİ
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin_panel.php");
    exit();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: giris.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. KULLANICI BİLGİLERİ VE VERİLERİ
// Kullanıcı adı ve şehir bilgisi
$query_user = "SELECT ad_soyad, sehir FROM users WHERE id = :user_id";
$stmt_user = $pdo->prepare($query_user);
$stmt_user->execute(['user_id' => $user_id]);
$user_data = $stmt_user->fetch(PDO::FETCH_ASSOC);

// Yerel Sesler (Yazılar)
$query_yerel_sesler = "SELECT * FROM yerel_sesler WHERE user_id = :user_id";
$stmt_yerel_sesler = $pdo->prepare($query_yerel_sesler);
$stmt_yerel_sesler->execute(['user_id' => $user_id]);
$yerel_sesler = $stmt_yerel_sesler->fetchAll(PDO::FETCH_ASSOC);

// Afet Planı Notları
$query_notlar = "SELECT * FROM notlar WHERE user_id = :user_id";
$stmt_notlar = $pdo->prepare($query_notlar);
$stmt_notlar->execute(['user_id' => $user_id]);
$notlar = $stmt_notlar->fetchAll(PDO::FETCH_ASSOC);

// 5. ÇIKIŞ İŞLEMİ
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: giris.php");
    exit();
}

// 6. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner">

        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Profil Sayfam</a>
        </header>

        <section>
            <header class="main">
                <h1 style="color: #800000;">Hoş Geldin, <?= htmlspecialchars($user_data['ad_soyad'] ?? 'Kullanıcı') ?></h1>
            </header>

            <div class="box">
                <h3 style="color: #3d4449;"><i class="icon solid fa-cog"></i> Profil Ayarları</h3>
                <ul class="actions">
                    <li><a href="kullanici_adi_degistir.php" class="button primary small">İsim Değiştir</a></li>
                    <li><a href="sifre_degistir.php" class="button small">Şifre Güncelle</a></li>
                    <li><a href="?logout=true" class="button small" style="box-shadow: inset 0 0 0 2px #f56a6a; color: #f56a6a !important;">Çıkış Yap</a></li>
                </ul>
            </div>

            <div class="row gtr-200">
                <div class="col-6 col-12-medium">
                    <h3><i class="icon solid fa-feather-alt"></i> Yazılarınız (Yerel Sesler)</h3>
                    <?php if ($yerel_sesler): ?>
                        <div class="table-wrapper">
                            <table class="alt">
                                <thead>
                                    <tr>
                                        <th>Başlık</th>
                                        <th>İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($yerel_sesler as $yerel_ses): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($yerel_ses['baslik']); ?></td>
                                            <td>
                                                <a href="yerel_ses_duzenle.php?id=<?= $yerel_ses['id']; ?>" class="icon solid fa-edit"><span class="label">Düzenle</span></a> &nbsp;
                                                <a href="yerel_ses_sil.php?id=<?= $yerel_ses['id']; ?>" class="icon solid fa-trash-alt" style="color: #f56a6a;" onclick="return confirm('Silmek istediğinize emin misiniz?');"></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>Henüz bir yerel ses paylaşmadınız.</p>
                    <?php endif; ?>
                </div>

                <div class="col-6 col-12-medium">
                    <h3><i class="icon solid fa-sticky-note"></i> Afet Planı Notlarınız</h3>
                    <?php if ($notlar): ?>
                        <div class="table-wrapper">
                            <table class="alt">
                                <thead>
                                    <tr>
                                        <th>Şehir</th>
                                        <th>Not Özeti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($notlar as $not): ?>
                                        <tr>
                                            <td>
                                                <strong>
                                                <?php
                                                    $stmt_s = $pdo->prepare("SELECT ad FROM sehirler WHERE id = :sid");
                                                    $stmt_s->execute(['sid' => $not['sehir_id']]);
                                                    $sh = $stmt_s->fetch(PDO::FETCH_ASSOC);
                                                    echo htmlspecialchars($sh['ad']);
                                                ?>
                                                </strong>
                                            </td>
                                            <td><?= nl2br(htmlspecialchars($not['notlar'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>Henüz bir plan notu kaydetmediniz.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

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