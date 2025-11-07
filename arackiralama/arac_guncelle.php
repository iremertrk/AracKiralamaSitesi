<?php
session_start();

if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');

if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

if (isset($_GET['id'])) {
    $arac_id = intval($_GET['id']);
    $sql = "SELECT * FROM araclar WHERE id = $arac_id";
    $sonuc = $baglanti->query($sql);
    $arac = $sonuc->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['guncelle_arac'])) {
    $arac_id = intval($_POST['arac_id']);
    $marka = $baglanti->real_escape_string($_POST['marka']);
    $model = $baglanti->real_escape_string($_POST['model']);
    $yil = intval($_POST['yil']);
    $fiyat = floatval($_POST['fiyat']);
    $kategori = $baglanti->real_escape_string($_POST['kategori']);

    $gorsel_sql = "";

    if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] == 0) {
        $uploads_dir = 'uploads';
        $tmp_name = $_FILES["gorsel"]["tmp_name"];
        $gorselAdi = time() . '_' . basename($_FILES["gorsel"]["name"]);
        move_uploaded_file($tmp_name, "$uploads_dir/$gorselAdi");

        $gorsel_sql = ", gorsel='$gorselAdi'";
    }

    $sql_update = "UPDATE araclar 
                SET marka='$marka', model='$model', yil=$yil, fiyat_gunluk=$fiyat, kategori='$kategori' $gorsel_sql 
                WHERE id=$arac_id";

    if ($baglanti->query($sql_update)) {
        header("Location: admin_panel.php");
        exit();
    } else {
        $message = "Hata: " . $baglanti->error;
    }
}

$baglanti->close();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araç Güncelle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .arac-gorsel {
            width: 100%;
            height: auto;
            max-width: 150px;
            margin: 0 auto;
        }

        .img-container {
            width: 100%;
            max-width: 150px;
            text-align: center;
        }
    </style>
</head>
<body class="container mt-5">

    <h2>Araç Güncelle</h2>

    <?php if (isset($message)): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form action="arac_guncelle.php?id=<?= $arac['id'] ?>" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="arac_id" value="<?= $arac['id'] ?>">
        
        <div class="mb-3">
            <label for="marka" class="form-label">Marka:</label>
            <input type="text" class="form-control" name="marka" value="<?= htmlspecialchars($arac['marka']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="model" class="form-label">Model:</label>
            <input type="text" class="form-control" name="model" value="<?= htmlspecialchars($arac['model']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="yil" class="form-label">Yıl:</label>
            <input type="number" class="form-control" name="yil" value="<?= $arac['yil'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="fiyat" class="form-label">Fiyat:</label>
            <input type="number" class="form-control" name="fiyat" value="<?= $arac['fiyat_gunluk'] ?>" required>
        </div>

        <div class="mb-3">
    <label for="kategori" class="form-label">Kategori:</label>
    <select class="form-select" name="kategori" required>
        <option value="">Seçiniz</option>
        <option value="SUV" <?= $arac['kategori'] == 'SUV' ? 'selected' : '' ?>>SUV</option>
        <option value="Sedan" <?= $arac['kategori'] == 'Sedan' ? 'selected' : '' ?>>Sedan</option>
        <option value="Hatchback" <?= $arac['kategori'] == 'Hatchback' ? 'selected' : '' ?>>Hatchback</option>
        <option value="Minivan" <?= $arac['kategori'] == 'Minivan' ? 'selected' : '' ?>>Minivan</option>
        <option value="Pickup" <?= $arac['kategori'] == 'Pickup' ? 'selected' : '' ?>>Pickup</option>
    </select>
</div>



        <div class="mb-3">
            <label class="form-label">Mevcut Görsel:</label><br>
            <div class="img-container">
                <?php if (!empty($arac['gorsel'])): ?>
                    <img src="uploads/<?= htmlspecialchars($arac['gorsel']) ?>" alt="Araç Görseli" class="arac-gorsel">
                <?php else: ?>
                    <p>Görsel yok</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="mb-3">
            <label for="gorsel" class="form-label">Yeni Görsel Seç:</label>
            <input type="file" class="form-control" name="gorsel">
        </div>

        <button type="submit" name="guncelle_arac" class="btn btn-primary">Güncelle</button>
    </form>

    <a href="admin_panel.php" class="btn btn-secondary mt-3">Geri Dön</a>

</body>
</html>
