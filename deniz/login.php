<?php 
session_start();
include 'db.php';
$err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $res = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$pass'");
    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['role'] = $row['role'];
        header("Location: " . ($row['role']=='admin' ? 'admin.php' : 'index.php'));
    } else {
        $err = "Hatalı şifre kral.";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<body style="background:#121212; color:white; font-family:sans-serif; display:flex; justify-content:center; align-items:center; height:100vh;">
    <div style="background:#1e1e1e; padding:40px; border-radius:8px; width:300px; text-align:center; border:1px solid #333;">
        <h2 style="color:#4caf50;">Giriş Yap</h2>
        <?php if($err) echo "<p style='color:red'>$err</p>"; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required style="width:100%; padding:10px; margin:5px 0; background:#333; border:none; color:white;">
            <input type="password" name="password" placeholder="Şifre" required style="width:100%; padding:10px; margin:5px 0; background:#333; border:none; color:white;">
            <button type="submit" style="width:100%; padding:10px; background:#4caf50; border:none; color:white; font-weight:bold; cursor:pointer;">Giriş</button>
        </form>
        <p><a href="register.php" style="color:#aaa;">Kayıt Ol</a></p>
    </div>
</body>
</html>