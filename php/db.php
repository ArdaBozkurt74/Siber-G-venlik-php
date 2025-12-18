<?php
try {
    $host = 'localhost';
    $dbname = 'siber'; // Burayı phpMyAdmin'deki DB adıyla değiştirin
    $username = 'root';
    $password = 'Ardabzkrt74!'; // WAMP varsayılan şifresi boştur

    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>