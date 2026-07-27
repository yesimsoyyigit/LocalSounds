<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. YAN MENÜ İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. BÖLGELERİ ÇEK
$query_bolgeler = "SELECT * FROM bolgeler";
$stmt_bolgeler = $pdo->query($query_bolgeler);
$bolgeler = $stmt_bolgeler->fetchAll(PDO::FETCH_ASSOC);

// 4. SEÇİLEN BÖLGE KONTROLÜ
$selected_bolge_id = isset($_GET['bolge']) ? (int)$_GET['bolge'] : ($bolgeler[0]['id'] ?? null);

// 5. SEÇİLEN BÖLGEYE GÖRE ŞEHİRLERİ ÇEK
$sehirler = [];
if ($selected_bolge_id) {
    $stmt = $pdo->prepare("SELECT * FROM sehirler WHERE bolge_id = :bid ORDER BY ad");
    $stmt->execute(['bid' => $selected_bolge_id]);
    $sehirler = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 6. SEÇİLEN ŞEHİR KONTROLÜ
$selected_sehir_id = isset($_GET['sehir']) ? (int)$_GET['sehir'] : ($sehirler[0]['id'] ?? null);

$sehir_mevcut_mu = false;
foreach ($sehirler as $s) {
    if ($s['id'] == $selected_sehir_id) { $sehir_mevcut_mu = true; break; }
}
if (!$sehir_mevcut_mu && !empty($sehirler)) {
    $selected_sehir_id = $sehirler[0]['id'];
}

// 7. PLANLARI ÇEK
$afet_planlari = [];
$selected_sehir_name = "Şehir Seçilmedi";
if ($selected_sehir_id) {
    $stmt = $pdo->prepare("SELECT * FROM afet_planlari WHERE sehir_id = :sid");
    $stmt->execute(['sid' => $selected_sehir_id]);
    $afet_planlari = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($sehirler as $s) {
        if ($s['id'] == $selected_sehir_id) { $selected_sehir_name = $s['ad']; break; }
    }
}

include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="wrapper">
    <div id="main">
        <div class="inner">
            <header id="header">
                <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Bölgesel Yönetim</a>
            </header>

            <section>
                <header class="main">
                    <h1 style="color: #800000;"><?php echo htmlspecialchars($selected_sehir_name); ?> Afet Planları</h1>
                </header>

                <div class="box" style="background: #fdfdfd; border-top: 4px solid #800000;">
                    <form action="bolgeler.php" method="get">
                        <div class="row gtr-uniform">
                            <div class="col-6 col-12-xsmall">
                                <label for="bolge">Bölge Seçin:</label>
                                <select name="bolge" id="bolge" onchange="this.form.submit()">
                                    <?php foreach ($bolgeler as $b): ?>
                                        <option value="<?= $b['id']; ?>" <?= ($b['id'] == $selected_bolge_id) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($b['ad']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6 col-12-xsmall">
                                <label for="sehir">Şehir Seçin:</label>
                                <select name="sehir" id="sehir" onchange="this.form.submit()">
                                    <?php if (!empty($sehirler)): ?>
                                        <?php foreach ($sehirler as $s): ?>
                                            <option value="<?= $s['id']; ?>" <?= ($s['id'] == $selected_sehir_id) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($s['ad']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option disabled>Şehir bulunamadı</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="posts">
                    <?php if (empty($afet_planlari)): ?>
                        <div class="box" style="width: 100%;"><p>Bu şehir için henüz bir afet planı kaydı bulunmuyor.</p></div>
                    <?php else: ?>
                        <?php foreach ($afet_planlari as $plan): ?>
                            <article class="box" style="width: 100%;">
                                <h3 style="color: #800000;"><i class="icon solid fa-file-alt"></i> <?= htmlspecialchars($plan['plan_adı']); ?></h3>
                                <p style="text-align: justify;"><?= nl2br(htmlspecialchars($plan['plan_detayları'])); ?></p>
                                
                                <div style="background: #f4f4f4; padding: 20px; border-radius: 8px; margin-top: 1.5em;">
                                    <h4><i class="icon solid fa-pen"></i> Kişisel Notunuz</h4>
                                    <form action="not_ekle.php" method="POST">
                                        <textarea name="notlar" rows="3" placeholder="Bu planla ilgili hatırlatıcılarınızı buraya yazın..." required></textarea>
                                        <input type="hidden" name="sehir_id" value="<?= $selected_sehir_id; ?>">
                                        <input type="hidden" name="plan_id" value="<?= $plan['id']; ?>">
                                        <ul class="actions small" style="margin-top: 10px;">
                                            <li><input type="submit" value="Notu Kaydet" class="button primary small" /></li>
                                        </ul>
                                    </form>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/navbar.php'); ?>
</div>

<script src="/InternetTabanli/assets/js/jquery.min.js"></script>
<script src="/InternetTabanli/assets/js/browser.min.js"></script>
<script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
<script src="/InternetTabanli/assets/js/util.js"></script>
<script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>