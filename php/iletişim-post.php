<?php
session_start();
include 'baglanti.php'; // Veritabanı bağlantı dosyanız

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Verileri Al ve Temizle (Güvenlik)
    $ad_soyad = htmlspecialchars(trim($_POST['ad_soyad']));
    $email = htmlspecialchars(trim($_POST['email']));
    $kurum = htmlspecialchars(trim($_POST['kurum']));
    $telefon = htmlspecialchars(trim($_POST['telefon']));
    $mesaj = htmlspecialchars(trim($_POST['mesaj']));

    // 2. Boş Alan Kontrolü
    if (empty($ad_soyad) || empty($email) || empty($mesaj)) {
        $_SESSION['form_durum'] = [
            'type' => 'hata',
            'mesaj' => 'Lütfen zorunlu alanları (Ad Soyad, Email, Mesaj) doldurunuz.'
        ];
        header("Location: iletisim.php");
        exit;
    }

    // 3. Veritabanına Kayıt (Prepared Statement - SQL Injection Korumalı)
    try {
        // Tablo adınızın 'iletisim_formu' olduğunu varsayıyorum
        $sql = "INSERT INTO iletisim_formu (ad_soyad, email, kurum, telefon, mesaj) VALUES (?, ?, ?, ?, ?)";
        $stmt = $db->prepare($sql); // $db değişkeni baglanti.php'den gelmeli
        $sonuc = $stmt->execute([$ad_soyad, $email, $kurum, $telefon, $mesaj]);

        if ($sonuc) {
            $_SESSION['form_durum'] = [
                'type' => 'basarili',
                'mesaj' => 'Mesajınız başarıyla bize ulaştı. En kısa sürede dönüş yapacağız.'
            ];
        } else {
            $_SESSION['form_durum'] = [
                'type' => 'hata',
                'mesaj' => 'Mesaj gönderilirken bir veritabanı hatası oluştu.'
            ];
        }

    } catch (PDOException $e) {
        $_SESSION['form_durum'] = [
            'type' => 'hata',
            'mesaj' => 'Sistem hatası: ' . $e->getMessage()
        ];
    }

    // 4. Sayfaya Geri Dön
    header("Location: iletisim.php");
    exit;
}
?>