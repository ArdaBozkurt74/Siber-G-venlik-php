<?php
include 'header.php'; // Veritabanı bağlantısını çağırdık

$mesaj_durumu = "";

// Form gönderildi mi kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = htmlspecialchars($_POST['ad_soyad']);
    $email = htmlspecialchars($_POST['email']);
    $kurum = htmlspecialchars($_POST['kurum']);
    $telefon = htmlspecialchars($_POST['telefon']);
    $mesaj = htmlspecialchars($_POST['mesaj']);

    if(!empty($ad_soyad) && !empty($email) && !empty($mesaj)) {
        $sorgu = $db->prepare("INSERT INTO iletisim_formu (ad_soyad, email, kurum, telefon, mesaj) VALUES (?, ?, ?, ?, ?)");
        $ekle = $sorgu->execute([$ad_soyad, $email, $kurum, $telefon, $mesaj]);

        if ($ekle) {
            $mesaj_durumu = "<script>alert('Mesajınız başarıyla gönderildi! En kısa sürede döneceğiz.');</script>";
        } else {
            $mesaj_durumu = "<script>alert('Bir hata oluştu, lütfen tekrar deneyin.');</script>";
        }
    } else {
        $mesaj_durumu = "<script>alert('Lütfen zorunlu alanları doldurunuz.');</script>";
    }
}
?>

<?php include 'header.php'; ?> <?php echo $mesaj_durumu; ?>   <section class="education-section">
    <div class="content">
      <div class="text-area">
        <h2>Siber Güvenlik Eğitimleri</h2>
        <p>Siber güvenlik eğitimini, teoriden pratiğe ve profesyonel dünyada deneyim kazanmaya kadar uzanan görevler dizisi olarak tanımlıyoruz.</p>
        <p>Sıfırdan uzman düzeyine uzanan, istihdam odaklı eğitimlerimiz ile öğrencilerimizi siber dünyaya hazırlıyoruz.</p>
      </div>
      <div class="image-area">
        <img src="images/eğitim.webp" alt="Siber güvenlik eğitimi" />
      </div>
    </div>
    <div class="photo-grid">
      <img src="images/eğitim1.jpg" alt="Eğitim fotoğrafı 1" />
      <img src="images/eğitim2.jpg" alt="Eğitim fotoğrafı 2" />
    </div>
  </section>

  <section class="statistics-section">
    <div class="containers">
      <h2 class="main-title">İstatistikler</h2>
      <p class="subheading">Eğitim organizasyonlarımız hakkında istatistikler</p>
      <div class="card-area">
        <div class="static-card">
          <h3 class="sayi">600+</h3>
          <h4 class="etiket">Öğrenci</h4>
          <p class="aciklama">600'den fazla öğrenciyi sektöre kazandırmanın haklı mutluluğunu yaşıyoruz.</p>
        </div>
        <div class="static-card">
          <h3 class="sayi">15+</h3>
          <h4 class="etiket">Eğitim</h4>
          <p class="aciklama">Bugüne kadar 15'den fazla yüz yüze eğitim organizasyonu ile öğrencilere ulaştık.</p>
        </div>
        <div class="static-card">
          <h3 class="sayi">1040 saat</h3>
          <h4 class="etiket">Eğitim süresi</h4>
          <p class="aciklama">Toplamda 1040 saati geçen eğitimlerimizde öğrenciler ile eğlenceli saatler geçirdik.</p>
        </div>
      </div>
    </div>
  </section>

  <section id="contact-section-id" class="contact-section">
    <div class="contact-container">
      <div class="contact-text">
        <h2>Siz de Siber Güvenlik Alanında Bilgi Sahibi Olmak İster misiniz?</h2>
        <p>Alanında uzman kadromuz ile eğitimler almak ve bizler gibi Siber Güvenlik alanında belirli yerlere gelmek için bizimle iletişim kurmayı unutmayınız.</p>
      </div>

      <div class="contact-form">
        <h3>Bilgilerinizi bırakın, en kısa sürede sizinle iletişime geçeceğiz.</h3>
        
        <form action="" method="POST">
          <div class="form-row">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
            <input type="email" name="email" placeholder="E-Posta" required>
          </div>
          <div class="form-row">
            <input type="text" name="kurum" placeholder="Kurum/Kuruluş">
            <input type="text" name="telefon" placeholder="Telefon">
          </div>
          <textarea name="mesaj" placeholder="Mesajınız" required></textarea>
          <button type="submit">Gönder</button>
        </form>
        </div>
    </div>
  </section>

<?php include 'footer.php'; ?> ```

