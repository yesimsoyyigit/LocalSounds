<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 1. ADMIN GİRİŞ KONTROLÜ
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: /InternetTabanli/proje/giris.php");
    exit();
}

// 2. SIDEBAR İÇİN AFET TÜRLERİ
$afet_turleri = $pdo->query("SELECT * FROM afet_turleri ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);

// 3. İŞLEMLER (POST)
$success_msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //  HAKKIMIZDA GÜNCELLEME
    if (isset($_POST['update_about'])) {
        $sql = "UPDATE hakkimizda_ayarlari SET ana_metin = ?, misyon = ?, vizyon = ? WHERE id = 1";
        $pdo->prepare($sql)->execute([$_POST['ana_metin'], $_POST['misyon'], $_POST['vizyon']]);
        $success_msg = "Hakkımızda sayfası güncellendi!";
    }
    // --- YENİ: AFET PLANI GÜNCELLEME ---
    if (isset($_POST['update_plan'])) {
        $plan_id = $_POST['edit_plan_id'];
        $yeni_detay = $_POST['edit_plan_detay'];
        $stmt = $pdo->prepare("UPDATE afet_planlari SET plan_detayları = ? WHERE id = ?");
        if($stmt->execute([$yeni_detay, $plan_id])) { $success_msg = "Şehir planı güncellendi!"; }
    }

    // --- EĞİTİM İÇERİĞİ GÜNCELLEME ---
    if (isset($_POST['update_education'])) {
        $kat_id = $_POST['edit_kategori_id'];
        $yeni_icerik = $_POST['edit_icerik'];
        $yeni_video = $_POST['edit_video_url'];
        $stmt = $pdo->prepare("UPDATE afet_kategorileri SET icerik = ?, video_url = ? WHERE id = ?");
        if($stmt->execute([$yeni_icerik, $yeni_video, $kat_id])) { $success_msg = "Eğitim içeriği güncellendi!"; }
    }
    
    // --- ANA SAYFA BANNER GÜNCELLEME ---
    if (isset($_POST['update_index'])) {
        $sql = "UPDATE ana_sayfa_ayarlari SET ana_baslik = ?, alt_baslik = ?, banner_aciklama = ?, banner_gorsel = ? WHERE id = 1";
        $pdo->prepare($sql)->execute([$_POST['ana_baslik'], $_POST['alt_baslik'], $_POST['banner_aciklama'], $_POST['banner_gorsel']]);
        $success_msg = "Ana sayfa güncellendi!";
    }

    // --- MESAJ YANITLAMA ---
    if (isset($_POST['message_id'])) {
        if ($_POST['action'] === 'cevapla') {
            $pdo->prepare("UPDATE iletisim_mesajlari SET durum = 'cevaplandi', cevap = ?, okundu = 0 WHERE id = ?")->execute([$_POST['cevap'], $_POST['message_id']]);
        } elseif ($_POST['action'] === 'reddet') {
            $pdo->prepare("UPDATE iletisim_mesajlari SET durum = 'reddedildi' WHERE id = ?")->execute([$_POST['message_id']]);
        }
    }

    // --- YEREL SESLER ONAY/RET ---
    if (isset($_POST['post_id'])) {
        if ($_POST['action'] === 'onayla') {
            $pdo->prepare("UPDATE yerel_sesler SET durum = 'onaylandı' WHERE id = ?")->execute([$_POST['post_id']]);
        } elseif ($_POST['action'] === 'reddet') {
            $pdo->prepare("UPDATE yerel_sesler SET durum = 'reddedildi' WHERE id = ?")->execute([$_POST['post_id']]);
        }
    }
}

// 4. VERİLERİ ÇEK
// hakkinda veileri cekme 
$about = $pdo->query("SELECT * FROM hakkimizda_ayarlari WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
//ana safya icerikleri veri cekme
$index_settings = $pdo->query("SELECT * FROM ana_sayfa_ayarlari WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
// mesajlar veri cekme
$messages = $pdo->query("SELECT * FROM iletisim_mesajlari WHERE durum = 'Beklemede'")->fetchAll(PDO::FETCH_ASSOC);
//yerel sesler veri cekme
$posts = $pdo->query("SELECT * FROM yerel_sesler WHERE durum = 'bekliyor'")->fetchAll(PDO::FETCH_ASSOC);
//egitim kategorilerini cekme
$all_categories = $pdo->query("SELECT ak.*, at.ad as afet_adi FROM afet_kategorileri ak JOIN afet_turleri at ON ak.afet_turu_id = at.id ORDER BY at.ad, ak.kategori_ad")->fetchAll(PDO::FETCH_ASSOC);
//sehir afet planlarini cekme
$all_plans = $pdo->query("SELECT ap.*, s.ad as sehir_adi FROM afet_planlari ap JOIN sehirler s ON ap.sehir_id = s.id ORDER BY s.ad")->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['logout'])) { session_destroy(); header("Location: /InternetTabanli/proje/giris.php"); exit(); }
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="wrapper">
    <div id="main">
        <div class="inner">
            <header id="header">
                <a href="admin_panel.php" class="logo"><strong>ADMIN</strong> / Yönetim Paneli</a>
            </header>

            <section>
                <header class="main">
                    <h1 style="color: #800000;">Yönetim Paneli</h1>
                    <?php if($success_msg) echo "<p style='color:green; font-weight:bold;'>$success_msg</p>"; ?>
                </header>

                <div class="box">
                    <h3><i class="icon solid fa-cog"></i> Banner Ayarları</h3>
                    <form method="POST">
                        <div class="row gtr-uniform">
                            <div class="col-6 col-12-xsmall"><input type="text" name="ana_baslik" value="<?= $index_settings['ana_baslik'] ?? '' ?>" placeholder="Ana Başlık"></div>
                            <div class="col-6 col-12-xsmall"><input type="text" name="alt_baslik" value="<?= $index_settings['alt_baslik'] ?? '' ?>" placeholder="Alt Başlık"></div>
                            <div class="col-12"><textarea name="banner_aciklama" rows="2"><?= $index_settings['banner_aciklama'] ?? '' ?></textarea></div>
                            <div class="col-12"><input type="text" name="banner_gorsel" value="<?= $index_settings['banner_gorsel'] ?? '' ?>"></div>
                            <div class="col-12"><button type="submit" name="update_index" class="button primary fit">Banner Güncelle</button></div>
                        </div>
                    </form>
                </div>
                <div class="box">
                    <h3><i class="icon solid fa-info-circle"></i> Hakkımızda Sayfası Yönetimi</h3>
                    <form method="POST">
                        <label>Ana Tanıtım Metni</label>
                        <textarea name="ana_metin" rows="3"><?= $about['ana_metin'] ?? '' ?></textarea>
                        <div class="row gtr-uniform" style="margin-top:10px;">
                            <div class="col-6 col-12-xsmall"><label>Misyonumuz</label><textarea name="misyon" rows="3"><?= $about['misyon'] ?? '' ?></textarea></div>
                            <div class="col-6 col-12-xsmall"><label>Vizyonumuz</label><textarea name="vizyon" rows="3"><?= $about['vizyon'] ?? '' ?></textarea></div>
                        </div>
                        <button type="submit" name="update_about" class="button primary fit" style="margin-top:10px;">Hakkımızda Güncelle</button>
                    </form>
                </div>

                <hr class="major" />

                <h3><i class="icon solid fa-map"></i> Şehir Planları Yönetimi</h3>
                <div class="table-wrapper">
                    <table class="alt">
                        <thead><tr><th>Şehir / Plan</th><th>İşlem</th></tr></thead>
                        <tbody>
                            <?php foreach ($all_plans as $p): ?>
                            <tr>
                                <td><strong><?= $p['sehir_adi'] ?></strong> - <?= $p['plan_adı'] ?></td>
                                <td><button class="button small" onclick="editPlan(<?= $p['id'] ?>, `<?= addslashes($p['plan_detayları']) ?>`, '<?= $p['sehir_adi'] ?>')">Düzenle</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="edit-plan-box" class="box" style="display:none; border-top: 4px solid #800000;">
                    <h3 id="plan-title">Plan Düzenle</h3>
                    <form method="POST">
                        <input type="hidden" name="edit_plan_id" id="edit_plan_id">
                        <textarea name="edit_plan_detay" id="edit_plan_detay" rows="5"></textarea>
                        <button type="submit" name="update_plan" class="button primary small" style="margin-top:10px;">Planı Kaydet</button>
                    </form>
                </div>

                <hr class="major" />
                <h3><i class="icon solid fa-book"></i> Eğitim İçerikleri</h3>
                <div class="table-wrapper">
                    <table class="alt">
                        <thead><tr><th>Kategori</th><th>İşlem</th></tr></thead>
                        <tbody>
                            <?php foreach ($all_categories as $cat): ?>
                            <tr>
                                <td><strong><?= $cat['afet_adi'] ?></strong> / <?= $cat['kategori_ad'] ?></td>
                                <td><button class="button small" onclick="editEducation(<?= $cat['id'] ?>, `<?= addslashes($cat['icerik']) ?>`, '<?= $cat['video_url'] ?>', '<?= $cat['kategori_ad'] ?>')">Düzenle</button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div id="edit-form-area" class="box" style="display:none; border-top: 4px solid #f56a6a;">
                    <h3 id="edit-title">Kategori Düzenle</h3>
                    <form method="POST">
                        <input type="hidden" name="edit_kategori_id" id="edit_kategori_id">
                        <textarea name="edit_icerik" id="edit_icerik" rows="5"></textarea>
                        <input type="text" name="edit_video_url" id="edit_video_url" style="margin-top:10px;">
                        <button type="submit" name="update_education" class="button primary small" style="margin-top:10px;">Eğitimi Kaydet</button>
                    </form>
                </div>

                <hr class="major" />
                <h3><i class="icon solid fa-envelope"></i> Bekleyen Mesajlar</h3>
                <div class="table-wrapper">
                    <table class="alt">
                        <?php foreach ($messages as $m): ?>
                        <tr>
                            <td><?= htmlspecialchars($m['ad']) ?><br><?= nl2br(htmlspecialchars($m['mesaj'])) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="message_id" value="<?= $m['id'] ?>">
                                    <textarea name="cevap" rows="2" placeholder="Yanıtınız..."></textarea>
                                    <button type="submit" name="action" value="cevapla" class="button primary small fit">Gönder</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <hr class="major" />
                <h3><i class="icon solid fa-bullhorn"></i> Bekleyen Yerel Sesler</h3>
                <div class="table-wrapper">
                    <table class="alt">
                        <?php foreach ($posts as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['baslik']) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="post_id" value="<?= $p['id'] ?>">
                                    <button type="submit" name="action" value="onayla" class="button primary small">Onayla</button>
                                    <button type="submit" name="action" value="reddet" class="button small">Ret</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>

                <ul class="actions"><li><a href="?logout=true" class="button primary fit" style="background-color:#f56a6a;">Admin Çıkışı</a></li></ul>
            </section>
        </div>
    </div>
    <?php include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/navbar.php'); ?>
</div>

<script>
function editPlan(id, detay, sehir) {
    document.getElementById('edit-plan-box').style.display = 'block';
    document.getElementById('edit_plan_id').value = id;
    document.getElementById('edit_plan_detay').value = detay;
    document.getElementById('plan-title').innerText = sehir + " Planı Düzenleniyor";
    window.location.hash = 'edit-plan-box';
}
function editEducation(id, icerik, video, ad) {
    document.getElementById('edit-form-area').style.display = 'block';
    document.getElementById('edit_kategori_id').value = id;
    document.getElementById('edit_icerik').value = icerik;
    document.getElementById('edit_video_url').value = video;
    document.getElementById('edit-title').innerText = ad + " Düzenleniyor";
    window.location.hash = 'edit-form-area';
}
</script>
<script src="/InternetTabanli/assets/js/jquery.min.js"></script>
<script src="/InternetTabanli/assets/js/browser.min.js"></script>
<script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
<script src="/InternetTabanli/assets/js/util.js"></script>
<script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>