<?php 
include 'db.php';
$err = ""; // Hata mesajı için değişken

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    // 1. Önce bu mail adresi veritabanında var mı diye bakıyoruz
    $kontrol = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($kontrol->num_rows > 0){
        // 2. Eğer mail varsa hata mesajını set ediyoruz
        $err = "⚠️ Bu mail adresi zaten kayıtlı.Lütfen giriş yapınız.";
    } else {
        // 3. Eğer mail yoksa kayıt işlemini yapıyoruz
        $conn->query("INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')");
        echo "<script>alert('Kayıt tamam! Şimdi giriş yapabilirsin.'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Cennet Marketleri - Kayıt</title>
</head>
<body style="background:#121212; color:white; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div style="background:#1e1e1e; padding:40px; border-radius:8px; width:300px; text-align:center; border:1px solid #333;">
        <h2 style="color:#2196f3;">Kayıt Ol</h2>
        
        <?php if($err): ?>
            <p style="color:#ff5252; background:rgba(255,82,82,0.1); padding:10px; border-radius:4px; font-size:14px;">
                <?php echo $err; ?>
            </p>
        <?php endif; ?>

        <form method="post">
            <input type="text" name="name" placeholder="Ad Soyad" required style="width:100%; padding:10px; margin:5px 0; background:#333; border:none; color:white;">
            <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; margin:5px 0; background:#333; border:none; color:white;">
            <input type="password" name="password" placeholder="Şifre" required style="width:100%; padding:10px; margin:5px 0; background:#333; border:none; color:white;">
            <button type="submit" style="width:100%; padding:10px; background:#2196f3; border:none; color:white; font-weight:bold; cursor:pointer; margin-top:10px;">Kayıt Ol</button>
        </form>
        <p><a href="login.php" style="color:#aaa; text-decoration:none; font-size:14px;">Zaten hesabın var mı? Giriş Yap</a></p>
    </div>
</body>
</html>