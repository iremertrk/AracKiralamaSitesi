<?php
session_start();
require_once('config/db.php');

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ad_soyad = $_POST['ad_soyad'];
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];
    $sifre_tekrar = $_POST['sifre_tekrar'];

    // Şifreler uyuşmazsa hata ver
    if ($sifre !== $sifre_tekrar) {
        $error_message = "Şifreler uyuşmuyor!";
    } else {
        // Şifreyi hashle
        $hashed_sifre = password_hash($sifre, PASSWORD_DEFAULT);
        $sql = "INSERT INTO kullanicilar (ad_soyad, email, sifre) VALUES (?, ?, ?)";
        $stmt = $baglanti->prepare($sql);
        $stmt->bind_param('sss', $ad_soyad, $email, $hashed_sifre);

        if ($stmt->execute()) {
            $success_message = "Başarıyla kayıt yapıldı.";
            $_POST = [];
        } else {
            $error_message = "Bir hata oluştu. Lütfen tekrar deneyin.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Kayıt Ol</title>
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

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        font-family: "Arial", sans-serif;
    }

    body {
        background: #aca1a1;
        color: var(--text-color);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        background: var(--form-bg);
        width: 768px;
        max-width: 100%;
        min-height: 520px;
        display: flex;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(0,0,0,0.25),
                    0 10px 10px rgba(0,0,0,0.22);
    }

    .form-container {
        padding: 50px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .form-container h2 {
        font-weight: bold;
        margin-bottom: 20px;
    }

    .form-container input {
        background: var(--input-bg);
        border: none;
        padding: 12px 15px;
        margin: 8px 0;
        width: 100%;
        border-radius: 5px;
        color: var(--text-color);
    }

    .form-container button {
        border: none;
        padding: 12px 45px;
        background-color: var(--button-bg);
        color: var(--button-text);
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
        margin-top: 20px;
        border-radius: 20px;
        transition: background 0.3s ease;
    }

    .form-container button:hover {
        background-color: #e1401d;
    }

    .form-container p {
        font-size: 14px;
        margin-top: 15px;
    }

    .form-container a {
        color: var(--link-color);
        text-decoration: none;
        font-weight: bold;
    }

    .overlay-container {
        background: var(--overlay-bg);
        flex: 1;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 50px;
        text-align: center;
    }

    .overlay-container h1 {
        font-size: 24px;
        font-weight: bold;
    }

    .overlay-container p {
        font-size: 14px;
        margin: 20px 0;
    }

    .overlay-container a {
        border: 2px solid #fff;
        padding: 10px 25px;
        border-radius: 20px;
        text-decoration: none;
        color: #fff;
        font-weight: bold;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .overlay-container a:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: scale(1.05);
    }

    .alert {
        background-color: var(--alert-bg);
        color: white;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 5px;
    }

    @media (max-width: 768px) {
        .container {
            flex-direction: column;
            width: 90%;
        }

        .overlay-container {
            padding: 30px;
        }

        .form-container {
            padding: 30px;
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
    <div class="form-container">
        <h2>Kayıt Ol</h2>

        <?php if (!empty($error_message)): ?>
            <div class="alert"><?= $error_message ?></div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="alert" style="background-color: #4CAF50;"><?= $success_message ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <input type="password" name="sifre_tekrar" placeholder="Şifre Tekrar" required>
            <button type="submit">KAYIT OL</button>
        </form>

        <a href="index.html" class="back-home">Ana sayfaya dön →</a>
        <p>Zaten üye misiniz? <a href="login.php">Giriş yap</a></p>
    </div>

    <div class="overlay-container">
        <h1>Hoş Geldiniz!</h1>
        <p>Hesabınız varsa giriş yaparak devam edin.</p>
        <a href="login.php">GİRİŞ YAP</a>
    </div>
</div>

</body>
</html>
