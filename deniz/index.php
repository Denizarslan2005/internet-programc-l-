<?php 
include 'header.php'; 

// Sipariş İşlemi
if (isset($_POST['buy'])) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    
    $pid = $_POST['product_id'];
    $pname = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = (int)$_POST['quantity'];
    $address = $conn->real_escape_string($_POST['address']);
    $cname = $_SESSION['name'];
    
    // Stok Kontrolü
    $check = $conn->query("SELECT stock FROM products WHERE id=$pid");
    $stock = $check->fetch_assoc()['stock'];
    
    if($stock >= $qty) {
        $total = $price * $qty;
        
        // 1. Siparişi Kaydet
        $conn->query("INSERT INTO orders (customer_name, product_name, quantity, total_price, address, order_type) VALUES ('$cname', '$pname', $qty, $total, '$address', 'online')");
        
        // 2. Stoku Düş
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
        
        echo "<div class='alert'>✅ Sipariş alındı! Kurye yola çıkıyor.</div>";
    } else {
        echo "<div class='alert error'>⛔ Stok yetersiz kral!</div>";
    }
}
?>

<h2 style="color:#4caf50;">🔥 Reyondaki Ürünler</h2>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
    <?php
    $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
    while($row = $result->fetch_assoc()):
    ?>
    <div class="card">
        <div style="height:150px; display:flex; align-items:center; justify-content:center; background:#fff; border-radius:4px; padding:10px; margin-bottom:10px;">
            <img src="<?php echo $row['image']; ?>" style="max-height:100%; max-width:100%;">
        </div>
        
        <h3><?php echo $row['name']; ?></h3>
        <div style="display:flex; justify-content:space-between; align-items:center;">
            <span class="price"><?php echo $row['price']; ?> ₺</span>
            <span class="stock">Stok: <?php echo $row['stock']; ?></span>
        </div>
        
        <?php if(isset($_SESSION['user_id']) && $row['stock'] > 0): ?>
            <form method="post" style="margin-top:15px; border-top:1px solid #333; padding-top:10px;">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                
                <div style="display:flex; gap:10px;">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $row['stock']; ?>" style="width:70px;">
                    <input type="text" name="address" placeholder="Adres..." required>
                </div>
                <button type="submit" name="buy">🛒 Sepete At</button>
            </form>
        <?php elseif($row['stock'] <= 0): ?>
            <button disabled style="background:#555; cursor:not-allowed;">Tükendi</button>
        <?php else: ?>
            <a href="login.php"><button style="background:#333;">Giriş Yap</button></a>
        <?php endif; ?>
    </div>
    <?php endwhile; ?>
</div>

<?php include 'footer.php'; ?>