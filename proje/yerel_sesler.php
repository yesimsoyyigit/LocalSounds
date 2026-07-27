<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. KULLANICI GİRİŞ KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header('Location: /InternetTabanli/proje/giris.php');
    exit;
}

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. FORM GÖNDERİLDİĞİNDE YENİ KAYIT EKLEME
$mesaj = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $baslik = $_POST['baslik'];
    $icerik = $_POST['icerik'];
    $sehir_id = $_POST['sehir_id'];
    $user_id = $_SESSION['user_id'];

    $query = "INSERT INTO yerel_sesler (user_id, sehir_id, baslik, icerik, durum) VALUES (?, ?, ?, ?, 'bekliyor')";
    $stmt = $pdo->prepare($query);
    if($stmt->execute([$user_id, $sehir_id, $baslik, $icerik])) {
        $mesaj = "Yerel Ses başarıyla kaydedildi! Yönetici onayından sonra yayınlanacaktır.";
    }
}

// 5. ONAYLANMIŞ YEREL SESLERİ ÇEKME
$sesler_query = "
    SELECT ys.*, s.ad AS sehir_ad, u.ad_soyad AS kullanici_ad_soyad
    FROM yerel_sesler ys
    LEFT JOIN sehirler s ON ys.sehir_id = s.id
    LEFT JOIN users u ON ys.user_id = u.id
    WHERE ys.durum = 'onaylandı'
    ORDER BY ys.id DESC
";
$sesler_result = $pdo->query($sesler_query);
$sesler = $sesler_result->fetchAll(PDO::FETCH_ASSOC);

// 6. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner">

        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Yerel Sesler</a>
        </header>

        <section>
            <header class="main">
                <h1 style="color: #800000;">Yerel Sesler</h1>
                <p>Deneyimlerinizi paylaşarak toplumsal hafızaya katkıda bulunun.</p>
            </header>

            <?php if ($mesaj): ?>
                <div class="box" style="background-color: #f0fdf4; color: #166534; border-color: #bbf7d0;">
                    <i class="icon solid fa-check-circle"></i> <?= $mesaj ?>
                </div>
            <?php endif; ?>

            <div class="box">
                <h3 style="color: #800000;"><i class="icon solid fa-pen-nib"></i> Deneyiminizi Paylaşın</h3>
                <form action="yerel_sesler.php" method="POST">
                    <div class="row gtr-uniform">
                        <div class="col-6 col-12-xsmall">
                            <label for="sehir">Şehir Seçin:</label>
                            <select name="sehir_id" id="sehir" required>
                                <option value="">- Şehir Seçiniz -</option>
                                <?php
                                $sehir_res = $pdo->query("SELECT * FROM sehirler ORDER BY ad");
                                while ($s = $sehir_res->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='{$s['id']}'>{$s['ad']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-6 col-12-xsmall">
                            <label for="baslik">Başlık:</label>
                            <input type="text" name="baslik" id="baslik" placeholder="Kısa ve öz bir başlık" required />
                        </div>
                        <div class="col-12">
                            <label for="icerik">Deneyiminiz:</label>
                            <textarea name="icerik" id="icerik" placeholder="Neler yaşadınız? Tavsiyeleriniz nelerdir?" rows="5" required></textarea>
                        </div>
                        <div class="col-12">
                            <ul class="actions">
                                <li><input type="submit" value="Paylaş" class="primary" style="background-color: #800000; border-color: #800000;" /></li>
                            </ul>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <section>
            <header class="major">
                <h2>Paylaşılan Deneyimler</h2>
            </header>
            <div class="posts">
                <?php if ($sesler): ?>
                    <?php foreach ($sesler as $ses): ?>
                        <article>
                            <h3 style="color: #800000;"><?= htmlspecialchars($ses['baslik']); ?></h3>
                            <p style="font-size: 0.9em; color: #7f888f; margin-bottom: 0.5em;">
                                <i class="icon solid fa-user"></i> <?= htmlspecialchars($ses['kullanici_ad_soyad']); ?> &nbsp; | &nbsp; 
                                <i class="icon solid fa-map-marker-alt"></i> <?= htmlspecialchars($ses['sehir_ad']); ?>
                            </p>
                            <p><?= nl2br(htmlspecialchars($ses['icerik'])); ?></p>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Henüz onaylanmış bir deneyim bulunmuyor. İlk paylaşan siz olun!</p>
                <?php endif; ?>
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