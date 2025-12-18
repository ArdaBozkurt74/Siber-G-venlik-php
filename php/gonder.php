<?php

// Hata raporlamayı kapat (canlı sunucuda hataları gizlemek için)
// error_reporting(0);

// Kontrol edilecek e-posta adresi (Form verilerinin gönderileceği sizin e-postanız)
$recipient_email = 'ardabozkurtbozkurtlu@gmail.com'; // ⚠️ BURAYI KENDİ E-POSTA ADRESİNİZLE DEĞİŞTİRİN

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Güvenlik: Kullanıcıdan gelen verileri temizle
    function clean_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    // Gerekli alanların doldurulup doldurulmadığını kontrol et
    if (empty($_POST['ad_soyad']) || empty($_POST['eposta']) || empty($_POST['mesaj'])) {
        header("Location: iletişim.php?durum=hata&mesaj=Lütfen gerekli tüm alanları doldurun.");
        exit;
    }

    // Form verilerini al ve temizle
    $ad_soyad  = clean_input($_POST['ad_soyad']);
    $eposta    = clean_input($_POST['eposta']);
    $kurum     = clean_input($_POST['kurum']);
    $telefon   = clean_input($_POST['telefon']);
    $mesaj     = clean_input($_POST['mesaj']);

    // E-posta içeriğini oluştur
    $email_subject = "Server Security Iletisim Formu: " . $ad_soyad;
    $email_body = "Ad Soyad: $ad_soyad\n";
    $email_body .= "E-Posta: $eposta\n";
    $email_body .= "Kurum/Kuruluş: $kurum\n";
    $email_body .= "Telefon: $telefon\n\n";
    $email_body .= "Mesaj:\n$mesaj\n";

    // E-posta başlıkları (Headers)
    $headers = "From: Server Security Web Sitesi <noreply@yourdomain.com>\r\n";
    $headers .= "Reply-To: $eposta\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // E-postayı Gönder
    if (mail($recipient_email, $email_subject, $email_body, $headers)) {
        // Başarılıysa kullanıcıyı sayfaya geri yönlendir
        header("Location: iletişim.php?durum=basarili");
        exit;
    } else {
        // Hata oluşursa
        header("Location: iletişim.php?durum=hata&mesaj=E-posta gönderimi başarısız oldu. Lütfen tekrar deneyin.");
        exit;
    }

} else {
    // Form POST metodu ile gönderilmediyse
    header("Location: iletişim.php");
    exit;
}
?>