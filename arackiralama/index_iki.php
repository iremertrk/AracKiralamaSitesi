<?php
$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');
if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

$arama = isset($_GET['arama']) ? $baglanti->real_escape_string($_GET['arama']) : "";

date_default_timezone_set('Europe/Istanbul');
$bugun = date("Y-m-d");

$sql = "SELECT * FROM araclar";
if (!empty($arama)) {
    $sql .= " WHERE 
        id LIKE '%$arama%' OR
        kategori LIKE '%$arama%' OR
        marka LIKE '%$arama%' OR
        model LIKE '%$arama%' OR
        yil LIKE '%$arama%' OR
        fiyat_gunluk LIKE '%$arama%'";
}
$sonuc = $baglanti->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araç Listeleme</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #776d70a2 !important;
            font-family: 'Segoe UI', sans-serif;
        }
        .table img {
            width: 100px;
            height: auto;
            border-radius: 8px;
        }
        .table th {
            background-color: #444;
            color: white;
        }
        .btn-primary {
            background-color: #4a148c;
            border-color: #4a148c;
        }
        .btn-primary:hover {
            background-color: #6a1b9a;
            border-color: #6a1b9a;
        }
    </style>
</head>
<body class="container mt-5 mb-5">

    <h2 class="mb-4 text-center">Mevcut Araçlar</h2>

    <a href="<?= isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php' ?>" class="btn btn-secondary mb-4">← Geri Dön</a>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="arama" class="form-control" placeholder="ID, Marka, Model, Yıl, Fiyat veya Kategori ara..." value="<?= htmlspecialchars($arama) ?>">
            <button type="submit" class="btn btn-dark">Ara</button>
        </div>
    </form>

    <table class="table table-bordered table-striped shadow">
        <thead>
            <tr>
                <th>ID</th>
                <th>Görsel</th>
                <th>Kategori</th>
                <th>Marka</th>
                <th>Model</th>
                <th>Yıl</th>
                <th>Fiyat (Günlük)</th>
                <th>Müsaitlik</th>
                <th>Kirala</th>
                <th>Detay</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sonuc->num_rows > 0): ?>
                <?php while($arac = $sonuc->fetch_assoc()): ?>
                        <?php
                        $arac_id = $arac['id'];

                        // Bugün kirada mı?
                        $kirada = $baglanti->query("
                            SELECT * FROM kayit 
                            WHERE arac_id = $arac_id 
                            AND '$bugun' >= start_date AND '$bugun' <= end_date
                            AND durum != 'iptal'
                        ")->num_rows > 0;
                    ?>
                    <tr>
                        <td><?= $arac['id'] ?></td>
                        <td>
                            <?php if (!empty($arac['gorsel'])): ?>
                                <img src="uploads/<?= htmlspecialchars($arac['gorsel']) ?>" alt="Araç Görseli">
                            <?php else: ?>
                                Görsel Yok
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($arac['kategori']) ?></td>
                        <td><?= htmlspecialchars($arac['marka']) ?></td>
                        <td><?= htmlspecialchars($arac['model']) ?></td>
                        <td><?= htmlspecialchars($arac['yil']) ?></td>
                        <td><?= htmlspecialchars($arac['fiyat_gunluk']) ?> ₺</td>
                        <td>
                            <?php if ($kirada): ?>
                                <span class="badge bg-danger">Kirada</span>
                            <?php else: ?>
                                <span class="badge bg-success">Müsait</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="kirala.php?arac_id=<?= $arac['id'] ?>" class="btn btn-primary btn-sm">Kirala</a>
                        </td>
                        <td>
                            <a href="detay.php?id=<?= $arac['id'] ?>" class="btn btn-info btn-sm">Detay</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center">Aradığınız kriterlere uygun araç bulunamadı.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php $baglanti->close(); ?>
