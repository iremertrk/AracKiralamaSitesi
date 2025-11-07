<?php
$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');
if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM araclar WHERE id = $id";
$sonuc = $baglanti->query($sql);

if ($sonuc->num_rows === 0) {
    die("Araç bulunamadı.");
}

$arac = $sonuc->fetch_assoc();

$doluTarihler = [];
$kiralamaSorgu = $baglanti->query("SELECT start_date, end_date FROM kayit WHERE arac_id = $id AND durum != 'iptal'");

while ($row = $kiralamaSorgu->fetch_assoc()) {
    $baslangic = strtotime($row['start_date']);
    $bitis = strtotime($row['end_date']);
    for ($i = $baslangic; $i <= $bitis; $i += 86400) {
        $doluTarihler[] = date('Y-m-d', $i);
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araç Detay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        body { background-color: #ececec; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 800px; }
        .img-large { max-width: 100%; border-radius: 10px; }

        /* Takvimde dolu gün stili */
        .ui-datepicker td a.dolu-tarih {
            color: white !important;
            border-radius: 50% !important;
        }
    </style>
</head>
<body class="container mt-5 mb-5">

    <h2 class="mb-4 text-center">Araç Detayları</h2>

    <div class="card shadow p-4">
        <?php if (!empty($arac['gorsel'])): ?>
            <img src="uploads/<?= htmlspecialchars($arac['gorsel']) ?>" alt="Araç Görseli" class="img-large mb-4">
        <?php endif; ?>

        <ul class="list-group mb-4">
            <li class="list-group-item"><strong>Kategori:</strong> <?= htmlspecialchars($arac['kategori']) ?></li>
            <li class="list-group-item"><strong>Marka:</strong> <?= htmlspecialchars($arac['marka']) ?></li>
            <li class="list-group-item"><strong>Model:</strong> <?= htmlspecialchars($arac['model']) ?></li>
            <li class="list-group-item"><strong>Yıl:</strong> <?= htmlspecialchars($arac['yil']) ?></li>
            <li class="list-group-item"><strong>Fiyat (Günlük):</strong> <?= htmlspecialchars($arac['fiyat_gunluk']) ?> ₺</li>
            <li class="list-group-item">
    <strong>Durum:</strong> 
    
    <?php

    date_default_timezone_set('Europe/Istanbul');
    $bugun = date('Y-m-d');
   $durumSorgu = $baglanti->query("SELECT * FROM kayit WHERE arac_id = $id AND '$bugun' >= start_date AND '$bugun' <= end_date AND durum != 'iptal'");
    if ($durumSorgu->num_rows > 0) {
        echo '<span class="badge bg-danger">Kirada</span>';
    } else {
        echo '<span class="badge bg-success">Müsait</span>';
    }
    ?>
</li>

        </ul>

        <h5 class="mt-4 mb-3">Aracın Kirada Olduğu Tarihler:</h5>
        <input type="text" id="tarihSec" class="form-control mb-3" placeholder="Tarih seçin" readonly>

        <div class="d-flex justify-content-between">
            <a href="<?= $_SERVER['HTTP_REFERER'] ?>" class="btn btn-secondary">← Geri Dön</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        const doluTarihler = <?= json_encode($doluTarihler) ?>;

        $(function () {
            $("#tarihSec").datepicker({
                dateFormat: "yy-mm-dd",
                firstDay: 1, 
                beforeShowDay: function (date) {
                    var d = $.datepicker.formatDate("yy-mm-dd", date);
                    if (doluTarihler.includes(d)) {
                        return [false, "dolu-tarih", "Dolu"];
                    }
                    return [true, "", "Müsait"];
                }
            });
        });
    </script>
</body>
</html>

<?php $baglanti->close(); ?>
