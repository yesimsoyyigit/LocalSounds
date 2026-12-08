🌍 LocalSounds – Yerel Sesler: Afet Portalı

**LocalSounds**, kullanıcıların doğal afetler hakkında eğitim içeriklerine ulaşmasını ve farklı şehirlerde yaşayan insanların afet deneyimlerini paylaşarak birbirlerinden öğrenmesini amaçlayan dinamik bir web uygulamasıdır.

Proje; afet bilincini artırmak, bilgiye erişimi kolaylaştırmak ve yerel deneyimlerin paylaşılabileceği dijital bir platform oluşturmak amacıyla geliştirilmiştir.

📌 Proje Hakkında

LocalSounds, afet yönetimi ve toplumsal farkındalık odağında geliştirilmiş bir web platformudur. Kullanıcılar afet türlerine göre eğitim içeriklerini inceleyebilir, afetlere yönelik bölgesel planlara ulaşabilir ve yerel deneyim paylaşımlarını görüntüleyebilir.

✨ Temel Özellikler

- **Afet Eğitimleri:** Deprem, sel, heyelan, yangın ve kuraklık gibi afet türlerine yönelik bilgilendirici içerikler.
- **Video İçerikleri:** Eğitim materyallerinin video bağlantılarıyla desteklenmesi.
- **Yerel Deneyim Paylaşımı:** Kullanıcıların yaşadıkları afet deneyimlerini paylaşabilmesi.
- **Bölgesel Afet Planları:** Şehir ve bölge bazlı afet planlarının sunulması.
- **Kullanıcı Yönetimi:** Kullanıcı hesapları ve profil bilgilerinin yönetimi.
- **İletişim Modülü:** Kullanıcı mesajlarının iletilmesi ve yanıt süreçlerinin yönetimi.
- **Dinamik İçerik Yönetimi:** Veritabanından alınan içeriklerin web arayüzünde görüntülenmesi.

🛠️ Kullanılan Teknolojiler

| Teknoloji | Kullanım Alanı |
|---|---|
| PHP | Backend geliştirme |
| MySQL | Veritabanı yönetimi |
| HTML5 | Sayfa yapısı |
| CSS3 | Arayüz tasarımı |
| JavaScript | İstemci tarafı etkileşimler |
| PDO | Veritabanı bağlantısı ve sorgu işlemleri |

🖥️ Proje Ekran Görüntüleri

<!-- Ekran görüntülerini images/screenshots klasörüne ekledikten sonra aşağıdaki alanları düzenleyin. -->

Ana Sayfa
![LocalSounds Ana Sayfa](images/screenshots/homepage.png)

Eğitim İçerikleri
![Eğitim İçerikleri](images/screenshots/education.png)

Yerel Deneyimler
![Yerel Deneyimler](images/screenshots/local-experiences.png)

 📂 Proje Yapısı

```text
LocalSounds/
│
├── assets/          # CSS, JavaScript ve diğer arayüz dosyaları
├── database/        # Veritabanı bağlantı dosyaları
├── images/          # Görseller
├── includes/        # Ortak PHP bileşenleri
├── proje/           # Proje sayfaları ve modülleri
├── index.php        # Ana sayfa
├── afet_yonetimi.sql # Veritabanı dosyası
└── README.md
```

⚙️ Kurulum

Projeyi yerel ortamda çalıştırmak için aşağıdaki adımları izleyebilirsiniz.

**1. Repoyu klonlayın**

```bash
git clone https://github.com/yesimsoyyigit/LocalSounds.git
```

**2. Veritabanını oluşturun**

MySQL üzerinde `afet_yonetimi` isimli bir veritabanı oluşturun ve proje içerisindeki `afet_yonetimi.sql` dosyasını içe aktarın.

**3. Veritabanı bağlantısını yapılandırın**

`database/db.php` dosyasını açarak kendi MySQL bağlantı bilgilerinizi girin.

**4. Yerel sunucuyu başlatın**

Apache ve MySQL servislerini başlatarak projeyi yerel sunucunuz üzerinden çalıştırın.

> Not: Projedeki bazı dosya yolları `/InternetTabanli/` dizinini referans almaktadır. Farklı bir klasörde çalıştırılması durumunda bu yolların yerel proje dizinine göre düzenlenmesi gerekebilir.

👩‍💻 Geliştirici

**Yeşim Soyyiğit**

Yönetim Bilişim Sistemleri | Bilgisayar Programcılığı

- GitHub: [yesimsoyyigit](https://github.com/yesimsoyyigit)
- LinkedIn: [Yeşim Soyyiğit](https://linkedin.com/in/yesim-soyyigit)

---

*LocalSounds – Afet farkındalığını artırmak ve yerel deneyimleri paylaşmak için geliştirilmiş bir web projesidir.*
