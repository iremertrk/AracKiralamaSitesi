<?php
session_start();

$show_2fa = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // İlk aşama: Giriş bilgileri kontrolü
        $admin_username = 'admin';
        $admin_password = 'admin123';

        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === $admin_username && $password === $admin_password) {
            
            //Başarılı giriş sonrası 2FA doğrulama kodu üretilir
            $_SESSION['pending_admin'] = true;
            $_SESSION['admin_verification_code'] = rand(100000, 999999);
            $show_2fa = true;
        } else {
            $error_message = "Geçersiz kullanıcı adı veya şifre!";
        }
    } elseif (isset($_POST['kod'])) {
        // İkinci aşama: Kod doğruysa admin oturumunu başlat
        $girilen_kod = $_POST['kod'];
        if ($girilen_kod == $_SESSION['admin_verification_code']) {
            $_SESSION['admin'] = true;
            unset($_SESSION['pending_admin'], $_SESSION['admin_verification_code']);
            header("Location: admin_panel.php");
            exit();
        } else {
            $error_message = "Doğrulama kodu hatalı!";
            $show_2fa = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Girişi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        :root {
            --bg-color: #f6f5f7;
            --text-color: #000;
            --form-bg: #fff;
            --input-bg: #eee;
            --button-bg: #ff4b2b;
            --button-text: #fff;
            --link-color: #ff4b2b;
            --alert-bg: #f44336;
            --overlay-bg: linear-gradient(to right, #ff4b2b, #ff416c);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #aca1a1;
            color: #333;
        }

        .container {
            width: 400px;
            padding: 40px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 14px 28px rgba(0,0,0,0.25),
                        0 10px 10px rgba(0,0,0,0.22);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 15px;
            margin-right: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: 5px;
            background: #eee;
            color: #000;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 5px rgba(255, 75, 43, 0.8);
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #ff4b2b;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #ff3a1a;
            transform: scale(1.05);
        }

        .alert {
            background-color: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .container {
                width: 90%;
                padding: 20px;
            }
        }

        .back-home {
            display: inline-block;
            margin-top: 15px;
            font-size: 13px;
            color: var(--link-color);
            text-decoration: none;
            font-style: italic;
            transition: color 0.3s ease;
        }

        .back-home:hover {
            color: var(--button-bg);
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Admin Girişi</h2>

    <?php if (isset($error_message)): ?>
        <div class="alert"><?= $error_message ?></div>
    <?php endif; ?>

    <?php if ($show_2fa): ?>
        <!-- 2FA doğrulama kodu ekranda gösterilir -->
        <form method="POST">
            <!-- DEBUG amaçlı gösterim -->
            <p><strong>Doğrulama Kodunuz:</strong> <?= $_SESSION['admin_verification_code'] ?></p>
            <div class="form-group">
                <label for="kod">Doğrulama Kodu:</label>
                <input type="text" name="kod" placeholder="6 haneli kod" required>
            </div>

            <button type="submit" class="btn">Kodu Doğrula</button>
        </form>
    <?php else: ?>
        <form method="POST">
            <div class="form-group">
                <label for="username">Kullanıcı Adı:</label>
                <input type="text" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Şifre:</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn">Giriş Yap</button>
        </form>
    <?php endif; ?>

    <a href="index.html" class="back-home">Ana sayfaya dön →</a>
</div>

</body>
</html>
