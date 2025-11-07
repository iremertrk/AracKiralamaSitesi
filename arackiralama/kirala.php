<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');
if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

if (!isset($_GET['arac_id'])) {
    die("Araç seçilmedi.");
}

$arac_id = intval($_GET['arac_id']);
$sql = "SELECT * FROM araclar WHERE id = $arac_id";
$sonuc = $baglanti->query($sql);
if ($sonuc->num_rows == 0) {
    die("Araç bulunamadı.");
}
$arac = $sonuc->fetch_assoc();
$fiyat_gunluk = $arac['fiyat_gunluk'];

$doluTarihler = [];
$kiralamaSorgu = $baglanti->query("SELECT start_date, end_date FROM kayit WHERE arac_id = $arac_id AND durum != 'iptal'");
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
    <title>Araç Kirala</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        .arac-card { display: flex; gap: 20px; align-items: center; margin-bottom: 30px; }
        .arac-img { width: 300px; height: 200px; object-fit: cover; border-radius: 10px; border: 1px solid #ccc; }
        #toplam_ucret_text { font-size: 1.2rem; font-weight: bold; margin-top: 10px; }

        .ui-datepicker td a.dolu-tarih {
            color: white !important;
            border-radius: 50% !important;
        }
    </style>
</head>
<body class="container mt-5">

<h2 class="mb-4">Araç Kiralama</h2>

<div class="card p-4">
    <div class="arac-card">
        <img src="uploads/<?= htmlspecialchars($arac['gorsel']) ?>" alt="Araç Görseli" class="arac-img">
        <div>
            <h4><?= htmlspecialchars($arac['marka']) ?> <?= htmlspecialchars($arac['model']) ?> (<?= htmlspecialchars($arac['yil']) ?>)</h4>
            <p><strong>Günlük Fiyat:</strong> <?= $fiyat_gunluk ?> ₺</p>
        </div>
    </div>

    <form action="kiralama_islem.php" method="POST">
        <input type="hidden" name="arac_id" value="<?= $arac['id'] ?>">
        <input type="hidden" name="user_id" value="<?= $user_id ?>">

        <div class="mb-3">
            <label for="start_date" class="form-label">Başlangıç Tarihi:</label>
            <input type="text" class="form-control" name="start_date" id="start_date" required readonly>
        </div>

        <div class="mb-3">
            <label for="end_date" class="form-label">Bitiş Tarihi:</label>
            <input type="text" class="form-control" name="end_date" id="end_date" required readonly>
        </div>

        <p id="toplam_ucret_text">Toplam Tutar: 0 ₺</p>

        <button type="submit" class="btn btn-success">Kirala</button>
        <a href="javascript:history.back()" class="btn btn-secondary ms-2">← Geri Dön</a>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    const fiyatGunluk = <?= $fiyat_gunluk ?>;
    const doluTarihler = <?= json_encode($doluTarihler) ?>;

    function hesaplaTutar() {
        const start = document.getElementById("start_date").value;
        const end = document.getElementById("end_date").value;
        const ucretText = document.getElementById("toplam_ucret_text");

        if (start && end) {
            const startDate = new Date(start);
            const endDate = new Date(end);
            const fark = (endDate - startDate) / (1000 * 60 * 60 * 24);

            if (fark >= 0) {
                const gunSayisi = fark + 1;
                const toplam = gunSayisi * fiyatGunluk;
                ucretText.textContent = "Toplam Tutar: " + toplam + " ₺";
            } else {
                ucretText.textContent = "Tarih seçimi hatalı!";
            }
        } else {
            ucretText.textContent = "Toplam Tutar: 0 ₺";
        }
    }

    function tarihEngelle(inputId) {
        $("#" + inputId).datepicker({
            dateFormat: "yy-mm-dd",
            beforeShowDay: function(date) {
                const d = $.datepicker.formatDate("yy-mm-dd", date);
                if (doluTarihler.includes(d)) {
                    return [false, "dolu-tarih", "Dolu"];
                }
                return [true, "", "Müsait"];
            },
            firstDay: 1,
            onSelect: function () {
                hesaplaTutar();
            }
        });
    }

    $(function () {
        tarihEngelle("start_date");
        tarihEngelle("end_date");
    });
</script>

</body>
</html>

<?php $baglanti->close(); ?>
