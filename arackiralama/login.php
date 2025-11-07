<?php
session_start();
$baglanti = new mysqli('localhost', 'root', '', 'oto_kiralama');
if ($baglanti->connect_error) die("Bağlantı Hatası: " . $baglanti->connect_error);

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2FA kodu girildiyse buraya girer
    if (isset($_POST['verification_code'])) {
        $girilen_kod = $_POST['verification_code'];
        // Oturumdaki doğrulama kodu ile karşılaştırma yapılır
        if (isset($_SESSION['verification_code']) && $girilen_kod == $_SESSION['verification_code']) {
            $_SESSION['user_id'] = $_SESSION['pending_user_id'];
            // Geçici oturum değişkenleri temizlenir
            unset($_SESSION['pending_user_id'], $_SESSION['verification_code']);
            // Kullanıcı yönlendirilir
            header("Location: kullanici.html");
            exit();
        } else {
            $error_message = "Doğrulama kodu hatalı!";
        }
    } else {
        // Giriş yapılıyorsa
        $email = $baglanti->real_escape_string($_POST['email']);
        $sifre = $_POST['sifre'];

        $sql = "SELECT * FROM kullanicilar WHERE email = '$email'";
        $sonuc = $baglanti->query($sql);

        if ($sonuc->num_rows > 0) {
            $kullanici = $sonuc->fetch_assoc();
            if (password_verify($sifre, $kullanici['sifre'])) {
                // Şifre doğruysa 2FA başlatılır
                $_SESSION['pending_user_id'] = $kullanici['id'];
                $_SESSION['verification_code'] = rand(100000, 999999); // 6 haneli random kod
            } else {
                $error_message = "Hatalı şifre!";
            }
        } else {
            $error_message = "Bu email adresiyle kayıtlı kullanıcı bulunamadı!";
        }
    }
}
$baglanti->close();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Giriş Yap</title>
  <style>
    :root {
      --bg-color: #f6f5f7;
      --text-color: #000;
      --form-bg: #fff;
      --input-bg: #eee;
      --button-bg: #ff4b2b;
      --button-hover-bg: #ff3a1a;
      --overlay-bg: linear-gradient(to right, #ff4b2b, #ff416c);
      --link-color: #333;
      --alert-bg: #f44336;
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
      animation: fadeIn 1s ease-in;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .container {
      background: var(--form-bg);
      width: 768px;
      max-width: 100%;
      min-height: 480px;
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

    .form-container input:focus {
      outline: none;
      box-shadow: 0 0 5px rgba(255, 75, 43, 0.8);
    }

    .form-container button {
      border: none;
      padding: 12px 45px;
      background-color: var(--button-bg);
      color: #fff;
      font-size: 12px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 20px;
      border-radius: 20px;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .form-container button:hover {
      background-color: var(--button-hover-bg);
      transform: scale(1.05);
    }

    .form-container a {
      font-size: 12px;
      color: var(--link-color);
      margin-top: 10px;
      text-decoration: none;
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
    <h2>Giriş Yap</h2>

    <?php if (!empty($error_message)): ?>
      <div class="alert"><?= $error_message ?></div>
    <?php endif; ?>

    <!-- 2FA KOD GİRİŞ ALANI -->
    <?php if (isset($_SESSION['verification_code'])): ?>
      <div class="alert">
        Giriş başarılı!<br>
        Lütfen doğrulama kodunu girin: <strong><?= $_SESSION['verification_code'] ?></strong>
      </div>
      <form action="login.php" method="POST">
        <input type="text" name="verification_code" placeholder="Doğrulama Kodu" required>
        <button type="submit">Kodu Doğrula</button>
      </form>
    <?php else: ?>
      <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="sifre" placeholder="Şifre" required>
        <button type="submit">GİRİŞ YAP</button>
      </form>
    <?php endif; ?>

    <a href="index.html" class="back-home">Ana sayfaya dön →</a>
  </div>

  <div class="overlay-container">
    <h1>Merhaba!</h1>
    <p>Kişisel bilgilerinizi girin ve bizimle yolculuğa başlayın</p>
    <a href="register.php">KAYIT OL</a>
  </div>
</div>

</body>
</html>
