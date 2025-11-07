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

    date_default_timezone_set('Europe/Istanbul');
    $bugun = date("Y-m-d");

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ekle'])) {
        $marka = $baglanti->real_escape_string($_POST['marka']);
        $model = $baglanti->real_escape_string($_POST['model']);
        $yil = intval($_POST['yil']);
        $fiyat = floatval($_POST['fiyat']);
        $kategori = $baglanti->real_escape_string($_POST['kategori']);

        $gorselAdi = null;
        if (isset($_FILES['gorsel']) && $_FILES['gorsel']['error'] == 0) {
            $uploads_dir = 'uploads';
            if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);
            $tmp_name = $_FILES["gorsel"]["tmp_name"];
            $gorselAdi = basename($_FILES["gorsel"]["name"]);
            move_uploaded_file($tmp_name, "$uploads_dir/$gorselAdi");
        }

        $sql = "INSERT INTO araclar (marka, model, yil, fiyat_gunluk, kategori, gorsel) 
                VALUES ('$marka', '$model', $yil, $fiyat, '$kategori', '$gorselAdi')";
        $message = $baglanti->query($sql) ? "Araç başarıyla eklendi!" : "Hata: " . $baglanti->error;
    }

    if (isset($_GET['sil'])) {
        $arac_id = intval($_GET['sil']);
        $baglanti->query("DELETE FROM araclar WHERE id = $arac_id");
        header("Location: admin_panel.php");
        exit();
    }

    $sonuc = $baglanti->query("SELECT * FROM araclar");
    ?>

    <!DOCTYPE html>
    <html lang="tr">
    <head>
        <meta charset="UTF-8">
        <title>Admin Paneli</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background-color: #f8f9fa; }
            .container { max-width: 1100px; }
            table td, table th { vertical-align: middle; }
            img.arac-gorsel {
                width: 120px;
                height: 80px;
                object-fit: cover;
                border-radius: 6px;
            }
        </style>
    </head>
    <body class="container py-5">

        <h2 class="mb-4 text-center">Admin Paneli</h2>

        <?php if (isset($message)): ?>
            <div class="alert alert-info text-center"><?= $message ?></div>
        <?php endif; ?>

        <div class="card mb-5">
            <div class="card-header bg-primary text-white">Yeni Araç Ekle</div>
            <div class="card-body">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Marka</label>
                            <input type="text" class="form-control" name="marka" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Model</label>
                            <input type="text" class="form-control" name="model" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Yıl</label>
                            <input type="number" class="form-control" name="yil" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Fiyat (₺)</label>
                            <input type="number" class="form-control" name="fiyat" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="kategori" required>
                                <option value="">Seçiniz</option>
                                <option value="SUV">SUV</option>
                                <option value="Sedan">Sedan</option>
                                <option value="Hatchback">Hatchback</option>
                                <option value="Minivan">Minivan</option>
                                <option value="Pickup">Pickup</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Görsel</label>
                            <input type="file" class="form-control" name="gorsel" required>
                        </div>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" name="ekle" class="btn btn-success">Araç Ekle</button>
                    </div>
                </form>
            </div>
        </div>

        <h4 class="mb-3">Araçlar</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Görsel</th>
                        <th>Marka</th>
                        <th>Model</th>
                        <th>Yıl</th>
                        <th>Fiyat</th>
                        <th>Kategori</th>
                        <th>Müsaitlik</th>
                        <th>Sil</th>
                        <th>Güncelle</th>
                        <th>Detay</th>

                    </tr>
                </thead>
                <tbody>
                    <?php if ($sonuc && $sonuc->num_rows > 0): ?>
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
                                        <img src="uploads/<?= htmlspecialchars($arac['gorsel']) ?>" class="arac-gorsel">
                                    <?php else: ?> Görsel Yok <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($arac['marka']) ?></td>
                                <td><?= htmlspecialchars($arac['model']) ?></td>
                                <td><?= htmlspecialchars($arac['yil']) ?></td>
                                <td><?= htmlspecialchars($arac['fiyat_gunluk']) ?> ₺</td>
                                <td><?= htmlspecialchars($arac['kategori']) ?></td>
                                <td>
                                <?php if ($kirada): ?>
                                    <span class="badge bg-danger">Kirada</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Müsait</span>
                                <?php endif; ?>
                            </td>
                                <td>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-id="<?= $arac['id'] ?>">
                                        Sil
                                    </button>
                                </td>
                                <td><a href="arac_guncelle.php?id=<?= $arac['id'] ?>" class="btn btn-sm btn-warning">Güncelle</a></td>
                                <td>
        <a href="admin_detay.php?id=<?= $arac['id'] ?>" class="btn btn-sm btn-info text-white">Detay</a>
    </td>

                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="10">Araç bulunamadı.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <a href="admin_logout.php" class="btn btn-outline-danger">Çıkış Yap</a>
        </div>

        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="confirmDeleteModalLabel">Silme Onayı</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Kapat"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="fs-5">Bu aracı silmek istediğinize emin misiniz?</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                        <a href="#" class="btn btn-danger" id="deleteConfirmBtn">Evet, Sil</a>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const confirmModal = document.getElementById('confirmDeleteModal');
            confirmModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const aracId = button.getAttribute('data-id');
                const deleteBtn = confirmModal.querySelector('#deleteConfirmBtn');
                deleteBtn.href = "?sil=" + aracId;
            });
        </script>

    </body>
    </html>

    <?php $baglanti->close(); ?>
