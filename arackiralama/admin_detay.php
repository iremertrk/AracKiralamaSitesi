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

if (!isset($_GET['id'])) {
    header("Location: admin_panel.php");
    exit();
}

$arac_id = intval($_GET['id']);

date_default_timezone_set('Europe/Istanbul');
$bugun = date("Y-m-d");

$alert_message = "";
if (isset($_GET['iptal'])) {
    $kira_id = intval($_GET['iptal']);
    $update = $baglanti->query("UPDATE kayit SET durum = 'iptal' WHERE id = $kira_id");
    if ($update) {
        $alert_message = "Kiralama başarıyla iptal edildi.";
    } else {
        $alert_message = "İptal işlemi sırasında hata oluştu!";
    }
}

$arac = $baglanti->query("SELECT * FROM araclar WHERE id = $arac_id")->fetch_assoc();
if (!$arac) {
    echo "Araç bulunamadı.";
    exit();
}

$sql = "
    SELECT k.id, k.user_id, k.start_date, k.end_date, k.toplam_ucret, k.durum, 
    u.ad_Soyad, u.email
    FROM kayit k
    JOIN kullanicilar u ON k.user_id = u.id
    WHERE k.arac_id = $arac_id
    ORDER BY k.start_date DESC
";

$kiralamalar = $baglanti->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Araç Detayları - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .arac-bilgi {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 30px;
        }
        .arac-bilgi img {
            max-width: 250px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }
        .arac-bilgi .detaylar {
            line-height: 1.6;
        }
    </style>
</head>
<body class="container py-5">

    <h2 class="mb-4">Araç Detayları - <?= htmlspecialchars($arac['marka'] . ' ' . $arac['model']) ?></h2>

    <div class="mb-4">
        <a href="admin_panel.php" class="btn btn-secondary">Geri Dön</a>
    </div>

    <?php if (!empty($alert_message)): ?>
        <div class="alert alert-info"><?= $alert_message ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Araç Bilgisi</div>
        <div class="card-body">
    <div class="arac-bilgi">
        <img src="<?= htmlspecialchars($arac['gorsel'] ? 'uploads/' . $arac['gorsel'] : 'uploads/default.png') ?>" alt="Araç Görseli">
        <div class="detaylar">
            <p><strong>Marka:</strong> <?= htmlspecialchars($arac['marka']) ?></p>
            <p><strong>Model:</strong> <?= htmlspecialchars($arac['model']) ?></p>
            <p><strong>Yıl:</strong> <?= htmlspecialchars($arac['yil']) ?></p>
            <p><strong>Kategori:</strong> <?= htmlspecialchars($arac['kategori']) ?></p>
            <p><strong>Günlük Fiyat:</strong> <?= htmlspecialchars($arac['fiyat_gunluk']) ?> ₺</p>
        </div>
    </div>
</div>

    </div>

    <h4>Kiralama Kayıtları</h4>
    <?php if ($kiralamalar && $kiralamalar->num_rows > 0): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Kiralama ID</th>
                    <th>Kullanıcı Adı</th>
                    <th>Email</th>
                    <th>Başlangıç</th>
                    <th>Bitiş</th>
                    <th>Ücret</th>
                    <th>Durum</th>
                    <th>İptal Et</th>
                </tr>
            </thead>
            <tbody>
                <?php while($kira = $kiralamalar->fetch_assoc()):
                    $durum = $kira['durum'];
                    if ($durum !== 'iptal') {
                        if ($kira['end_date'] < $bugun) {
                            $durum = 'gecmis';
                        } elseif ($kira['start_date'] <= $bugun && $kira['end_date'] >= $bugun) {
                            $durum = 'aktif';
                        } else {
                            $durum = 'yaklasan';
                        }
                    }
                ?>
                    <tr>
                        <td><?= $kira['id'] ?></td>
                        <td><?= htmlspecialchars($kira['ad_Soyad']) ?></td>
                        <td><?= htmlspecialchars($kira['email']) ?></td>
                        <td><?= htmlspecialchars($kira['start_date']) ?></td>
                        <td><?= htmlspecialchars($kira['end_date']) ?></td>
                        <td><?= number_format($kira['toplam_ucret'], 2) ?> ₺</td>
                        <td>
                            <?php
                            switch ($durum) {
                                case 'iptal':
                                    echo '<span class="badge bg-danger">İptal Edildi</span>';
                                    break;
                                case 'gecmis':
                                    echo '<span class="badge bg-secondary">Geçmiş</span>';
                                    break;
                                case 'aktif':
                                    echo '<span class="badge bg-success">Aktif</span>';
                                    break;
                                case 'yaklasan':
                                    echo '<span class="badge bg-warning text-dark">Yaklaşan</span>';
                                    break;
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($durum !== 'iptal' && $durum !== 'gecmis'): ?>
                                <a href="#" 
                                class="btn btn-sm btn-danger" 
                                data-bs-toggle="modal" 
                                data-bs-target="#confirmCancelModal" 
                                data-id="<?= $kira['id'] ?>" 
                                data-aracid="<?= $arac_id ?>">
                                İptal Et
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Bu araç için kiralama kaydı bulunmamaktadır.</p>
    <?php endif; ?>

    <div class="modal fade" id="confirmCancelModal" tabindex="-1" aria-labelledby="confirmCancelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="confirmCancelModalLabel">İptal Onayı</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Kapat"></button>
                </div>
                <div class="modal-body text-center">
                    <p class="fs-5">Bu kiralamayı iptal etmek istediğinize emin misiniz?</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Vazgeç</button>
                    <a href="#" class="btn btn-danger" id="cancelConfirmBtn">Evet, İptal Et</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const cancelModal = document.getElementById('confirmCancelModal');
        cancelModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const kiraId = button.getAttribute('data-id');
            const aracId = button.getAttribute('data-aracid');
            const cancelBtn = cancelModal.querySelector('#cancelConfirmBtn');
            cancelBtn.href = "?id=" + aracId + "&iptal=" + kiraId;
        });
    </script>

</body>
</html>

<?php $baglanti->close(); ?>
