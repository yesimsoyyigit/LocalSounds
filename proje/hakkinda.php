<?php
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');
$afet_turleri = $pdo->query("SELECT * FROM afet_turleri ORDER BY ad")->fetchAll(PDO::FETCH_ASSOC);
// Hakkımızda verilerini çek
$about = $pdo->query("SELECT * FROM hakkimizda_ayarlari WHERE id = 1")->fetch(PDO::FETCH_ASSOC);

include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>
<div id="wrapper">
    <div id="main">
        <div class="inner">
            <header id="header"><a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Hakkımızda</a></header>
            <section>
                <header class="main"><h1 style="color: #800000; text-align: center;">Hakkımızda</h1></header>
                <div class="box">
                    <h2 style="color: #800000;">Bölgelere Yolculuk, Kişisel Anılar</h2>
                    <hr /><p><?= nl2br(htmlspecialchars($about['ana_metin'])) ?></p>
                </div>
                <div class="row">
                    <div class="col-6 col-12-small"><div class="box"><h3 style="color: #800000;">Misyonumuz</h3><p><?= nl2br(htmlspecialchars($about['misyon'])) ?></p></div></div>
                    <div class="col-6 col-12-small"><div class="box"><h3 style="color: #800000;">Vizyonumuz</h3><p><?= nl2br(htmlspecialchars($about['vizyon'])) ?></p></div></div>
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