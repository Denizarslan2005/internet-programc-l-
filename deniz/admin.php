<?php 
include 'header.php'; 

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("<div class='container alert error'>Yetkin yok evlat.</div>");
}

$msg = "";

// 1. Yeni Ürün Ekleme
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $img = $_POST['image'];
    $conn->query("INSERT INTO products (name, price, stock, image) VALUES ('$name', $price, $stock, '$img')");
    $msg = "✅ Ürün rafa dizildi.";
}

//  Ürün Silme İşlemi
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id']; // Güvenlik için sayıya çevirelim
    $conn->query("DELETE FROM products WHERE id = $delete_id");
    $msg = "🗑️ Ürün reyondan kaldırıldı kanka.";
}


// 2. MANUEL SATIŞ (Kasa İşlemi)
if (isset($_POST['manual_sale'])) {
    $pid = $_POST['product_id'];
    $qty = $_POST['quantity'];
    $cname = $_POST['customer_name']; // "Ahmet Abi" vs.
    
    // Ürün bilgilerini çek
    $p_res = $conn->query("SELECT * FROM products WHERE id=$pid");
    $p_row = $p_res->fetch_assoc();
    
    if($p_row['stock'] >= $qty) {
        $total = $p_row['price'] * $qty;
        $pname = $p_row['name'];
        
        // Siparişi 'manual' olarak kaydet
        $conn->query("INSERT INTO orders (customer_name, product_name, quantity, total_price, address, order_type) VALUES ('$cname', '$pname', $qty, $total, 'Elden Teslim', 'manual')");
        
        // Stoku düş
        $conn->query("UPDATE products SET stock = stock - $qty WHERE id=$pid");
        $msg = "✅ Satış kasaya işlendi. ($total ₺)";
    } else {
        $msg = "⛔ Stok yetersiz patron!";
    }
}
?>

<h2 style="color:#ffcc80;">⚙️ Market Yönetim Paneli</h2>
<?php if($msg) echo "<div class='alert'>$msg</div>"; ?>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">
    
    <div class="card" style="border:1px solid #ffcc80;">
        <h3 style="color:#ffcc80; margin-top:0;">📝 Manuel Satış (Kasa)</h3>
        <form method="post">
            <label>Müşteri Adı / Not:</label>
            <input type="text" name="customer_name" placeholder="Örn: Mehmet Bey (Elden)" required>
            
            <label>Ürün Seç:</label>
            <select name="product_id">
                <?php
                $pr = $conn->query("SELECT * FROM products");
                while($p = $pr->fetch_assoc()) {
                    echo "<option value='{$p['id']}'>{$p['name']} ({$p['price']} ₺) - Stok: {$p['stock']}</option>";
                }
                ?>
            </select>
            
            <label>Adet:</label>
            <input type="number" name="quantity" value="1" min="1" required>
            
            <button type="submit" name="manual_sale" style="background:#ff9800;">Satışı Gir</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">📦 Yeni Stok Ekle</h3>
        <form method="post">
            <input type="text" name="name" placeholder="Ürün Adı" required>
            <input type="number" step="0.01" name="price" placeholder="Fiyat" required>
            <input type="number" name="stock" placeholder="Stok Adedi" required>
            <input type="text" name="image" placeholder="Resim URL (http://...)" required>
            <button type="submit" name="add_product">Rafa Ekle</button>
        </form>
    </div>

    <div class="card">
    <h3>📦 Mevcut Ürünleri Yönet</h3>
    <table style="width:100%; border-collapse: collapse;">
        <tr>
            <th>Resim</th>
            <th>Ürün Adı</th>
            <th>Fiyat</th>
            <th>Stok</th>
            <th>İşlem</th>
        </tr>
        <?php
        $products = $conn->query("SELECT * FROM products ORDER BY id DESC");
        while($p = $products->fetch_assoc()):
        ?>
        <tr>
            <td><img src="<?php echo $p['image']; ?>" width="40" style="border-radius:4px;"></td>
            <td><?php echo $p['name']; ?></td>
            <td><?php echo $p['price']; ?> ₺</td>
            <td><?php echo $p['stock']; ?></td>
            <td>
                <a href="admin.php?delete_id=<?php echo $p['id']; ?>" 
                   onclick="return confirm('Bu ürünü siliyorum kanka, emin misin?')" 
                   style="color:#ef9a9a; text-decoration:none; font-weight:bold;">[ SİL ]</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</div>

<div class="card">
    <h3>🧾 Son Hareketler (Satış Raporu)</h3>
    <table>
        <tr>
            <th>Tür</th>
            <th>Müşteri</th>
            <th>Ürün</th>
            <th>Adet</th>
            <th>Tutar</th>
            <th>Tarih</th>
        </tr>
        <?php
        $orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");
        while($o = $orders->fetch_assoc()):
            $typeColor = ($o['order_type'] == 'manual') ? '#ffcc80' : '#a5d6a7';
        ?>
        <tr>
            <td style="color:<?php echo $typeColor; ?>"><?php echo strtoupper($o['order_type']); ?></td>
            <td><?php echo $o['customer_name']; ?></td>
            <td><?php echo $o['product_name']; ?></td>
            <td><?php echo $o['quantity']; ?></td>
            <td><?php echo $o['total_price']; ?> ₺</td>
            <td><small><?php echo $o['date']; ?></small></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'footer.php'; ?>