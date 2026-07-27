<?php
session_start();
// 1. VERİTABANI BAĞLANTISI
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/database/db.php');

// 2. OTURUM KONTROLÜ
if (!isset($_SESSION['user_id'])) {
    header("Location: /InternetTabanli/proje/giris.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 3. YAN MENÜ (SIDEBAR) HATASINI ÖNLEMEK İÇİN VERİ ÇEKME
$query_afet_turleri = "SELECT * FROM afet_turleri ORDER BY ad";
$stmt_afet_turleri = $pdo->query($query_afet_turleri);
$afet_turleri = $stmt_afet_turleri->fetchAll(PDO::FETCH_ASSOC);

// 4. KULLANICININ MESAJLARINI SORGULAMA
$query = "SELECT * FROM iletisim_mesajlari WHERE user_id = :user_id ORDER BY tarih DESC";
$stmt = $pdo->prepare($query);
$stmt->execute(['user_id' => $user_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. HEADER'I DAHİL ET
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/header.php');
?>

<div id="main">
    <div class="inner">

        <header id="header">
            <a href="/InternetTabanli/index.php" class="logo"><strong>AFET PORTALI</strong> / Mesajlarım</a>
        </header>

        <section>
            <header class="main">
                <h1 style="color: #800000;">Gönderdiğim Mesajlar</h1>
                <p>Destek taleplerinizin durumunu buradan takip edebilirsiniz.</p>
            </header>

            <?php if (!empty($messages)): ?>
                <div class="table-wrapper">
                    <table class="alt">
                        <thead>
                            <tr>
                                <th>Mesaj Detayı</th>
                                <th>Durum</th>
                                <th>Cevap</th>
                                <th>Tarih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($messages as $message): ?>
                                <tr>
                                    <td>
                                        <strong>ID: #<?= htmlspecialchars($message['id']) ?></strong><br>
                                        <?= nl2br(htmlspecialchars($message['mesaj'])) ?>
                                    </td>
                                    <td>
                                        <?php 
                                            // Harf duyarlılığını ve Türkçe karakter farkını ortadan kaldırmak için
                                            $durum_check = strtolower($message['durum']);
                                            
                                            // Eğer durum 'cevaplandi' veya 'cevaplandı' ise yeşil yap
                                            if ($durum_check == 'cevaplandi' || $durum_check == 'cevaplandı') {
                                                $renk = '#28a745'; // Başarı Yeşili
                                                $ikon = 'fa-check-circle';
                                                $metin = 'Cevaplandı';
                                            } else {
                                                $renk = '#f56a6a'; // Uyarı Kırmızısı
                                                $ikon = 'fa-circle';
                                                $metin = ucfirst(htmlspecialchars($message['durum']));
                                            }
                                        ?>
                                        <span style="color: <?= $renk ?>; font-weight: bold;">
                                            <i class="icon solid <?= $ikon ?>"></i> <?= $metin ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(!empty($message['cevap'])): ?>
                                            <div class="box" style="padding: 10px; margin-bottom: 0; background: #f0fdf4; border-left: 3px solid #28a745;">
                                                <?= htmlspecialchars($message['cevap']) ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="font-style: italic; color: #999;">İşlem bekliyor...</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('d.m.Y', strtotime($message['tarih'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="box" style="text-align: center;">
                    <p>Henüz bir mesajınız bulunmamaktadır.</p>
                    <ul class="actions stacked">
                        <li><a href="/InternetTabanli/proje/iletisim.php" class="button primary">Yeni Mesaj Gönder</a></li>
                    </ul>
                </div>
            <?php endif; ?>

            <ul class="actions">
                <li><a href="/InternetTabanli/index.php" class="button">Anasayfaya Dön</a></li>
            </ul>
        </section>

    </div>
</div>

<?php 
include($_SERVER['DOCUMENT_ROOT'] . '/InternetTabanli/includes/navbar.php'); 
?>

    </div> 
    <script src="/InternetTabanli/assets/js/jquery.min.js"></script>
    <script src="/InternetTabanli/assets/js/browser.min.js"></script>
    <script src="/InternetTabanli/assets/js/breakpoints.min.js"></script>
    <script src="/InternetTabanli/assets/js/util.js"></script>
    <script src="/InternetTabanli/assets/js/main.js"></script>

</body>
</html>