<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'db.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CENNET MARKETLERİ</title>
    <style>
        body { background-color: #121212; color: #e0e0e0; font-family: 'Consolas', sans-serif; margin: 0; padding-bottom: 50px; }
        
        /* Navbar - Market Yeşili */
        nav { background: #1b5e20; padding: 15px 20px; border-bottom: 3px solid #4caf50; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-size: 24px; font-weight: bold; color: #fff; text-decoration: none; letter-spacing: 2px; }
        nav a { color: #a5d6a7; text-decoration: none; margin-left: 20px; font-weight: bold; transition:0.3s; }
        nav a:hover { color: #fff; }

        .container { max-width: 1100px; margin: 30px auto; padding: 20px; }
        .card { background: #1e1e1e; padding: 20px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #333; box-shadow: 0 4px 10px rgba(0,0,0,0.5); }
        
        input, select, textarea, button { width: 100%; padding: 12px; margin-top: 5px; border-radius: 4px; border: 1px solid #444; background: #2c2c2c; color: white; box-sizing: border-box; }
        button { background: #4caf50; color: #fff; font-weight: bold; border: none; cursor: pointer; margin-top:10px; text-transform: uppercase; }
        button:hover { background: #66bb6a; }
        
        .price { font-size: 1.4em; color: #66bb6a; font-weight: bold; }
        .stock { color: #ff9800; font-size: 0.9em; }
        .alert { padding: 15px; background: #2e7d32; color: white; margin-bottom: 15px; border-radius: 4px; text-align: center; }
        .error { background: #c62828; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; color:#ddd; }
        th, td { padding: 12px; border-bottom: 1px solid #333; text-align: left; }
        th { color: #4caf50; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="brand">🛒 Cennet Marketleri</a>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php" style="color:#ffcc80;">⚙️ Yönetim Paneli</a>
            <?php endif; ?>
           <span>👤 <?php echo $_SESSION['name'] ?? 'Kullanıcı'; ?></span>
            <a href="logout.php" style="color:#ef9a9a;">Çıkış</a>
        <?php else: ?>
            <a href="login.php">Giriş</a>
            <a href="register.php">Kayıt</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">