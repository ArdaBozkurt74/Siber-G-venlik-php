<?php 
include 'header.php'; // Header dosyanızın var olduğunu varsayıyorum

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php if (isset($_SESSION['form_durum'])): ?>
    <?php 
        $durum = $_SESSION['form_durum']['type'];
        $mesaj = $_SESSION['form_durum']['mesaj'];
        
        $style = "padding: 15px; margin: 20px auto; max-width: 1000px; border-radius: 5px; font-weight: bold; text-align: center;";
        $msg_style = ($durum == 'basarili') 
            ? "background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;" 
            : "background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;";
    ?>
    <div style="<?php echo $style . $msg_style; ?>">
        <?php echo $mesaj; ?>
    </div>
    <?php unset($_SESSION['form_durum']); ?>
<?php endif; ?>

<section class="contact-sections">
  <div class="office-info">
    <div class="icon">
      <i class="fas fa-map-marker-alt"></i>
    </div>
    <h2>Bartın Ofisimiz</h2>
    <p>Kemerköprü mah./Cumhuriyet sk./no:1881/Bartın</p>
    <p><a href="mailto:info@serversecurity.com">info@serversecurity.com</a></p>
    <br>
    <a href="https://maps.google.com" target="_blank" class="map-link">
      📍 Haritada Gör
    </a>
  </div>
  <div class="map">
    <iframe 
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3016.0!2d32.33!3d41.63!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDHCsDM3JzQ4LjAiTiAzMsKwMjAnMDAuMCJF!5e0!3m2!1str!2str!4v1600000000000!5m2!1str!2str"
      width="100%"
      height="350"
      style="border:0;"
      allowfullscreen=""
      loading="lazy">
    </iframe>
  </div>
</section>

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<section id="contact-section-id" class="contact-section">
  <div class="contact-container">
    <div class="contact-text">
      <h2>Şirketinizi saldırılardan korumak ister misiniz?</h2>
      <p>
        Alanında uzman etik hacker kadromuz ile bilişim altyapınızdaki zafiyet ve zayıflıklarınızı
        kötü niyetli saldırganlar bulmadan önce size raporlamak için sabırsızlanıyoruz.
      </p>
    </div>

    <div class="contact-form">
      <h3>Bilgilerinizi bırakın, en kısa sürede sizinle iletişime geçeceğiz.</h3>
      
      <form action="iletisim-post.php" method="POST">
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
<?php include 'footer.php';?>