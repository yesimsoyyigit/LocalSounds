<div id="sidebar">
    <div class="inner">

        <section id="search" class="alt">
            <form method="get" action="/InternetTabanli/proje/arama.php">
                <input type="text" name="query" id="query" placeholder="Ara..." />
            </form>
        </section>

        <nav id="menu">
            <header class="major">
                <h2>Menü</h2>
            </header>
            <ul>
                <li><a href="/InternetTabanli/index.php"><i class="icon solid fa-home"></i> Anasayfa</a></li>
                <li>
                    <span class="opener"><i class="icon solid fa-graduation-cap"></i> Eğitimler</span>
                    <ul>
                        <?php if (!empty($afet_turleri)): ?>
                            <?php foreach ($afet_turleri as $afet): ?>
                                <li>
                                    <a href="/InternetTabanli/proje/egitimler.php?afet=<?= $afet['id']; ?>">
                                        <?= htmlspecialchars($afet['ad']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <li><a href="/InternetTabanli/proje/bolgeler.php"><i class="icon solid fa-map-marker-alt"></i> Bölgeler</a></li>
                <li><a href="/InternetTabanli/proje/yerel_sesler.php"><i class="icon solid fa-bullhorn"></i> Yerel Sesler</a></li>
                <li><a href="/InternetTabanli/proje/iletisim.php"><i class="icon solid fa-phone"></i> İletişim</a></li>
                <li><a href="/InternetTabanli/proje/hakkinda.php"><i class="icon solid fa-pen"></i> Hakkında</a></li>
                <li><a href="/InternetTabanli/proje/mesajlarim.php"><i class="icon solid fa-comments"></i> Mesajlarım</a></li>
                <li><a href="/InternetTabanli/proje/profil.php"><i class="icon solid fa-user"></i> Profil</a></li>
            </ul>
        </nav>

        <footer id="footer">
            <p class="copyright">&copy; 2026 Afet Portalı.</p>
        </footer>

    </div>
</div>