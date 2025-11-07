<?php
session_start();

$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');
if ($baglanti->connect_error) {
    die("Bağlantı Hatası: " . $baglanti->connect_error);
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

$sql_user = "SELECT ad_Soyad FROM kullanicilar WHERE id = $user_id";
$result_user = $baglanti->query($sql_user);
$user_data = $result_user->fetch_assoc();

date_default_timezone_set('Europe/Istanbul');
$bugun = date("Y-m-d");

$sql = "SELECT k.id, a.marka, a.model, a.gorsel, k.start_date, k.end_date, k.toplam_ucret, k.durum
        FROM kayit k
        JOIN araclar a ON k.arac_id = a.id
        WHERE k.user_id = $user_id
        ORDER BY k.start_date DESC";

$sonuc = $baglanti->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kiralama Geçmişiniz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        img {
            width: 100px;
            height: auto;
            border-radius: 8px;
        }
    </style>
</head>
<body class="container mt-5">

    <h2 class="mb-3">Kiralama Geçmişiniz</h2>
    <p><strong>Hoş geldiniz, <?= htmlspecialchars($user_data['ad_Soyad']) ?> (ID: <?= $user_id ?>)</strong></p>

    <a href="index_iki.php?user_id=<?= $user_id ?>" class="btn btn-success mb-3">Araç Kirala</a>
    <a href="kullanici.html" class="btn btn-secondary mb-3 ms-2">Ana Sayfaya Dön</a>
    <a href="logout.php" class="btn btn-danger mb-3 float-end">Çıkış Yap</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Görsel</th>
                <th>Araç</th>
                <th>Başlangıç Tarihi</th>
                <th>Bitiş Tarihi</th>
                <th>Toplam Ücret</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sonuc->num_rows > 0): ?>
                <?php while($kiralama = $sonuc->fetch_assoc()): ?>
                    <tr>
                        <td><?= $kiralama['id'] ?></td>
                        <td>
                            <?php if (!empty($kiralama['gorsel'])): ?>
                                <img src="uploads/<?= htmlspecialchars($kiralama['gorsel']) ?>" alt="Araç Görseli">
                            <?php else: ?>
                                Görsel Yok
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($kiralama['marka']) ?> <?= htmlspecialchars($kiralama['model']) ?></td>
                        <td><?= htmlspecialchars($kiralama['start_date']) ?></td>
                        <td><?= htmlspecialchars($kiralama['end_date']) ?></td>
                        <td><?= number_format($kiralama['toplam_ucret'], 2) ?> ₺</td>
                        <td>
                            <?php
                            if ($kiralama['durum'] === 'iptal') {
                                echo '<span class="badge bg-danger">İptal Edildi</span>';
                            } elseif ($kiralama['end_date'] < $bugun) {
                                echo '<span class="badge bg-secondary">Geçmiş</span>';
                            } elseif ($kiralama['start_date'] <= $bugun && $kiralama['end_date'] >= $bugun) {
                                echo '<span class="badge bg-success">Aktif</span>';
                            } else {
                                echo '<span class="badge bg-warning text-dark">Yaklaşan</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Kiralama geçmişiniz bulunmamaktadır.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>

<?php $baglanti->close(); ?>
