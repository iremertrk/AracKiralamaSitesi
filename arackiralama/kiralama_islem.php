<?php
session_start();

$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');

if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

$arac_id = isset($_POST['arac_id']) ? intval($_POST['arac_id']) : 0;
$user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';

// Eksik veri kontrolü
if (!$arac_id || !$user_id || !$start_date || !$end_date) {
    die("Eksik bilgiler gönderildi.");
}

// Tarih kontrolü
if (strtotime($start_date) > strtotime($end_date)) {
    die("Başlangıç tarihi, bitiş tarihinden büyük olamaz!");
}

// Seçilen tarihlerin çakışıp çakışmadığını kontrol et
$sql_cakisiyor_mu = "SELECT * FROM kayit 
    WHERE arac_id = $arac_id 
    AND durum != 'iptal'
    AND (
        (start_date <= '$end_date' AND end_date >= '$start_date')
    )";


$sonuc_cakisiyor = $baglanti->query($sql_cakisiyor_mu);

if ($sonuc_cakisiyor->num_rows > 0) {
    die("Seçilen tarihlerde bu araç zaten kiralanmış. Lütfen başka bir tarih seçin.");
}

// Araç fiyatını çek
$sql_arac = "SELECT fiyat_gunluk FROM araclar WHERE id = $arac_id";
$sonuc_arac = $baglanti->query($sql_arac);

if ($sonuc_arac->num_rows == 0) {
    die("Seçilen araç bulunamadı.");
}

$arac = $sonuc_arac->fetch_assoc();
$fiyat = $arac['fiyat_gunluk'];

// Gün sayısını bul
$gun_sayisi = (strtotime($end_date) - strtotime($start_date)) / (60 * 60 * 24) + 1;

// Toplam ücreti hesapla
$toplam_ucret = $gun_sayisi * $fiyat;

// Kayıt ekle
$sql_kayit = "INSERT INTO kayit (user_id, arac_id, start_date, end_date, toplam_ucret, durum) VALUES ($user_id, $arac_id, '$start_date', '$end_date', $toplam_ucret, 'beklemede')";


if ($baglanti->query($sql_kayit) === TRUE) {
    echo "
    <!DOCTYPE html>
    <html lang='tr'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Başarılı</title>
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
            }
            .modal-overlay {
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background: rgba(0,0,0,0.5);
                display: flex;
                justify-content: center;
                align-items: center;
                z-index: 1000;
            }
            .modal-box {
                background: white;
                padding: 30px;
                border-radius: 8px;
                box-shadow: 0 4px 15px rgba(0,0,0,0.3);
                text-align: center;
            }
            .modal-box h2 {
                margin-bottom: 20px;
            }
            .modal-box button {
                padding: 10px 20px;
                background-color: #007bff;
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                cursor: pointer;
            }
            .modal-box button:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class='modal-overlay'>
            <div class='modal-box'>
                <h2>Araç başarıyla kiralandı!</h2>
                <button onclick=\"window.location.href='kiralamalarim.php'\">Tamam</button>
            </div>
        </div>
    </body>
    </html>";
} else {
    echo "Hata oluştu: " . $baglanti->error;
}

$baglanti->close();
?>
