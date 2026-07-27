<?php
// 1. VERİTABANI BAĞLANTISI
// Klasör yapını InternetTabanli olarak baz alıyoruz
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 3. İSABETLİ ARAMA İŞLEMİ
$results = [];
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';

if (!empty($search_query)) {
    // Sorgu Mantığı: Aranan kelime afet adıyla tam eşleşiyorsa öncelik verir, 
    // veya içerik/başlık içinde geçiyorsa getirir.
    $stmt = $pdo->prepare(
        "SELECT ak.*, at.ad AS afet_turu 
        FROM afet_kategorileri ak
        LEFT JOIN afet_turleri at ON ak.afet_turu_id = at.id
        WHERE (
            at.ad LIKE ? 
            OR ak.kategori_ad LIKE ? 
            OR ak.icerik LIKE ?
        )
        ORDER BY (CASE WHEN at.ad LIKE ? THEN 0 ELSE 1 END), ak.kategori_ad ASC"
    );

    $param = '%' . $search_query . '%';
    
    // Parametreyi 4 kez gönderiyoruz (3 arama şartı + 1 sıralama şartı için)
    $stmt->execute([$param, $param, $param, $param]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 4. HEADER DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner">

        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Arama Sonuçları</a>
        </header>

        <section>
            <header class="main">
                <h1 style="color: #800000;">Arama Sonuçları</h1>
                <?php if (!empty($search_query)): ?>
                    <p>"<strong><?= htmlspecialchars($search_query) ?></strong>" araması için <?= count($results) ?> sonuç listeleniyor.</p>
                <?php else: ?>
                    <p>Lütfen arama kutusuna bir kelime yazınız.</p>
                <?php endif; ?>
            </header>

            <div class="posts">
                <?php if (count($results) > 0): ?>
                    <?php foreach ($results as $result): ?>
                        <article class="box" style="background: #fff; border-left: 6px solid #800000; transition: transform 0.2s;">
                            <h3 style="margin-bottom: 0.5em;">
                                <a href="/InternetTabanli/proje/egitimler.php?afet=<?= $result['afet_turu_id'] ?>&kategori=<?= $result['id'] ?>" style="color: #800000; text-decoration: none;">
                                    <?= htmlspecialchars($result['kategori_ad']) ?>
                                </a>
                            </h3>
                            <p style="margin-bottom: 1em;">
                                <span class="badge" style="background: #f4f4f4; padding: 5px 10px; border-radius: 4px; font-size: 0.8em; color: #555;">
                                    <i class="icon solid fa-tag"></i> Afet Türü: <strong><?= htmlspecialchars($result['afet_turu']) ?></strong>
                                </span>
                            </p>
                            <p><?= substr(strip_tags($result['icerik']), 0, 200) . '...' ?></p>
                            <ul class="actions">
                                <li>
                                    <a href="/InternetTabanli/proje/egitimler.php?afet=<?= $result['afet_turu_id'] ?>&kategori=<?= $result['id'] ?>" class="button small">Detayı Gör</a>
                                </li>
                            </ul>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php if (!empty($search_query)): ?>
                        <div class="box" style="text-align: center; border-style: dashed;">
                            <i class="icon solid fa-search-minus" style="font-size: 3em; color: #ccc; margin-bottom: 0.5em;"></i>
                            <p>Üzgünüz, "<?= htmlspecialchars($search_query) ?>" ile ilgili bir sonuç bulamadık.</p>
                            <ul class="actions stacked">
                                <li><a href="/InternetTabanli/index.php" class="button primary">Ana Sayfaya Dön</a></li>
                            </ul>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </section>

    </div>
</div>

<?php 
// 5. NAVBAR'I EN SONA (VEYA GEREKEN YERE) EKLEYİN
include('../includes/navbar.php'); 
?>

    </div> <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>

</body>
</html>