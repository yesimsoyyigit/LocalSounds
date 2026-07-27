<?php
// 1. ÖNCE VERİTABANI BAĞLANTISI
// Yolun başına $_SERVER['DOCUMENT_ROOT'] koymak her zaman en güvenlisidir
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. TÜM VERİ ÇEKME İŞLEMLERİNİ BURADA YAPIN (Header ve Navbar'dan önce)
// Afet Türleri
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

$selected_afet_id = isset($_GET['afet']) ? $_GET['afet'] : (count($afet_turleri) > 0 ? $afet_turleri[0]['id'] : null);

// Kategoriler
$kategoriler = [];
if ($selected_afet_id) {
    $query_kategoriler = "SELECT * FROM afet_kategorileri WHERE afet_turu_id = :afet_id ORDER BY id";
    $stmt_kategoriler = $pdo->prepare($query_kategoriler);
    $stmt_kategoriler->bindParam(':afet_id', $selected_afet_id, PDO::PARAM_INT);
    $stmt_kategoriler->execute();
    $kategoriler = $stmt_kategoriler->fetchAll(PDO::FETCH_ASSOC);
}

$selected_kategori_id = isset($_GET['kategori']) ? $_GET['kategori'] : (count($kategoriler) > 0 ? $kategoriler[0]['id'] : null);

// İçerik
$icerik = null;
if ($selected_kategori_id) {
    $query_icerik = "SELECT icerik, video_url FROM afet_kategorileri WHERE id = :kategori_id";
    $stmt_icerik = $pdo->prepare($query_icerik);
    $stmt_icerik->bindParam(':kategori_id', $selected_kategori_id, PDO::PARAM_INT);
    $stmt_icerik->execute();
    $icerik = $stmt_icerik->fetch(PDO::FETCH_ASSOC);
}

function parse_youtube_id($url) {
    preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/[^\n\s]+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $matches);
    return isset($matches[1]) ? $matches[1] : '';
}

// 3. ŞİMDİ GÖRÜNÜMÜ ÇAĞIRIN (Artık tüm değişkenler tanımlı)
include('../includes/header.php'); 
?>

<div id="main">
    <div class="inner">
        <header id="header">
            <a href="#" class="logo"><strong>EĞİTİMLER</strong></a>
        </header>

        <section>
            <div class="row gtr-50 gtr-uniform" style="margin-bottom: 2em;">
                <?php if (!empty($kategoriler)): ?>
                    <?php foreach ($kategoriler as $kategori): ?>
                        <div class="col-3 col-6-small">
                            <a href="egitimler.php?afet=<?php echo $selected_afet_id; ?>&kategori=<?php echo $kategori['id']; ?>" 
                               class="button fit <?php echo ($kategori['id'] == $selected_kategori_id) ? 'primary' : ''; ?>">
                                <?php echo $kategori['kategori_ad']; ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Bu afet türü için kategori bulunamadı.</p>
                <?php endif; ?>
            </div>

            <div class="box">
                <?php if ($icerik): ?>
                    <p><?php echo nl2br($icerik['icerik']); ?></p>
                    <?php if (!empty($icerik['video_url'])): ?>
                        <hr class="major" />
                        <div style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 8px;">
                            <iframe style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;" 
                                    src="https://www.youtube.com/embed/<?php echo parse_youtube_id($icerik['video_url']); ?>" 
                                    frameborder="0" allowfullscreen></iframe>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p>İçerik yüklenemedi.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<?php 
// 4. NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>
</body>
</html>