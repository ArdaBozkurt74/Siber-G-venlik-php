<?php include 'header.php'; ?>

<!-- Hero Bölümü -->
<section class="hero" id="home">
  <div class="hero-left">
    <img src="images/anasayfa1.jpg" alt="Server Security Main Image">
  </div>

  <div class="hero-right">
    <img src="images/anasayfa2.jpg" alt="Server Security Secondary Image">
  </div>

  <div class="hero-text">
    <h1>Güvenliğinizi Geleceğe Taşıyoruz</h1>
    <p>Server Security olarak verilerinizi, altyapınızı ve sistemlerinizi en üst düzeyde koruma altına alıyoruz.</p>
    <a href="#detay" class="btn">Detaylı Bilgi</a>
  </div>
</section>

<!-- Detay Bölümü -->
<section id="detay" class="services">
  <h2>Siber Güvenlik Hizmetlerimiz</h2>
  <div class="services-container">
    <div class="service-card">
      <h3><i class="fa-solid fa-user-secret"></i> Sızma Testi Hizmeti</h3>
      <p>Kurumunuza ait tüm kaynaklara yönelik güvenlik testlerinizi gerçekleştirin...</p>
      <a href="sizma.php" class="details-btn">Detaylar →</a>
    </div>

    <div class="service-card">
      <h3><i class="fa-solid fa-shield-halved"></i> Endüstriyel Kontrol Sistemleri Siber Güvenlik Değerlendirmesi</h3>
      <p>Üretim sistemlerinize yönelik yapılabilecek siber saldırıya karşı risklerinizi önceden öğrenin.</p>
    </div>

    <div class="service-card">
      <h3><i class="fa-solid fa-coins"></i> Finansal Sistemlere Yönelik Siber Güvenlik Denetimleri</h3>
      <p>Finansal işlemler için kullandığınız sistemlerin güvenlik olgunluğunu ölçün.</p>
    </div>

    <div class="service-card">
      <h3><i class="fa-solid fa-lock"></i> Sürekli Güvenlik Testleri</h3>
      <p>Kurumunuzun tüm varlıklarına 7/24 güvenlik taramaları gerçekleştirerek hazırlıklı olun.</p>
      <a href="guvenlik.php" class="details-btn">Detaylar →</a>
    </div>

    <div class="service-card">
      <h3><i class="fa-solid fa-book"></i> Eğitim Hizmetleri</h3>
      <p>Kurum içi personelinize yönelik güncel siber saldırı yöntemlerini öğrenin.</p>
      <a href="egitim.php" class="details-btn">Detaylar →</a>
    </div>

    <div class="service-card">
      <h3><i class="fa-solid fa-vial"></i> Siber Güvenlik Hizmet/Ürün Denetleme ve İyileştirme Hizmeti</h3>
      <p>Siber güvenlik yatırımlarınızı denetleyin ve en iyi hamleleri yapın.</p>
    </div>
  </div>
</section>

<section class="security-section">
  <div class="images">
    <img src="images/yazılım1.jpg" alt="Siber güvenlik" class="img-top">
    <img src="images/yazılım2.jpg" alt="Veri koruma" class="img-bottom">
  </div>

  <div class="content">
    <h2>Güvenlik Testlerine Guide Yaklaşımı</h2>
    <p>SERVER CSS kurumsal güvenlik ihtiyaçlarınızı analiz eder...</p>

    <div class="sub-sections">
      <div class="sub">
        <h3>Siber Güvenlik Yatırımları</h3>
        <p>Yaptığınız yatırımları değerlendirir ve sürece yol gösterici olur.</p>
      </div>
      <div class="sub">
        <h3>Siber Güvenlik Personelleri</h3>
        <p>Uçtan uca tüm güvenlik önlemlerinizi test eder.</p>
      </div>
    </div>
  </div>
</section>

<section class="contact-section">
  <div class="contact-container">
    <div class="contact-text">
      <h2>Siber saldırılara karşı önleminiz var mı?</h2>
      <p><i>Etik hacker ekibimizle sisteminizdeki zafiyetleri sizden önce tespit ediyoruz.</i></p>
    </div>

    <div class="contact-form">
      <h3>Bilgilerinizi bırakın, en kısa sürede sizinle iletişime geçeceğiz.</h3>
      <form>
        <div class="form-row">
          <input type="text" placeholder="Ad Soyad">
          <input type="email" placeholder="E-Posta">
        </div>
        <div class="form-row">
          <input type="text" placeholder="Kurum/Kuruluş">
          <input type="text" placeholder="Telefon">
        </div>
        <textarea placeholder="Mesajınız"></textarea>
        <button type="submit">Gönder</button>
      </form>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
