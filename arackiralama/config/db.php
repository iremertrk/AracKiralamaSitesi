<?php
$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');

if ($baglanti->connect_error) {
    die('Veritabanı bağlantı hatası: ' . $baglanti->connect_error);
}
?>
