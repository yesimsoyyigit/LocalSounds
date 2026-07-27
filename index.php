<?php
session_start();
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// Sidebar verisi
$afet_turleri = $pdo->query("SELECT * FROM afet_turleri ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);

// Panelden gelen ayarları çek
$index_settings = $pdo->query("SELECT * FROM ana_sayfa_ayarlari WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="wrapper">
    <div id="main">
        <div class="inner">
            <header id="header">
                <a href="index.php" class="logo"><strong>YEREL SESLER: AFET PORTALI</strong></a>
            </header>

            <section id="banner">
                <div class="content">
                    <header>
                        <h1><?= htmlspecialchars($index_settings['ana_baslik']) ?></h1>
                        <p><?= htmlspecialchars($index_settings['alt_baslik']) ?></p>
                    </header>
                    <p><?= nl2br(htmlspecialchars($index_settings['banner_aciklama'])) ?></p>
                    <ul class="actions stacked">
                        <li><a href="proje/egitimler.php" class="button primary large fit">Hemen Eğitime Başla</a></li>
                        <li><a href="proje/yerel_sesler.php" class="button large fit">Deneyimleri Dinle</a></li>
                    </ul>
                </div>
                <span class="image object">
                    <img src="<?= htmlspecialchars($index_settings['banner_gorsel']) ?>" alt="Afet Yönetimi" />
                </span>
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