<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>X PIONEER 1'S PRODUCTS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="main-header">
    <h1>X PIONEER 1'S PRODUCTS</h1>
    <nav>
        <a href="index.php">DASHBOARD</a>
        <a href="home.php">GALLERY VIEW</a>
        <a href="categories/index.php">MANAGE CATEGORIES</a>
        <a href="products/index.php">MANAGE PRODUCTS</a>
    </nav>
</header>

<div class="container">
    <div class="gold-box">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id_product DESC LIMIT 1");
        $item = $stmt->fetch();
        if($item): ?>
            <span style="background:#000; color:#fff; padding:5px 10px; font-size:12px; font-family:Arial;">HEADLINE</span>
            <h2 style="font-size:2.5rem; margin:15px 0;"><?= htmlspecialchars($item['title']) ?></h2>
            <img src="<?= !empty($item['image_url']) ? $item['image_url'] : 'https://via.placeholder.com/800x400' ?>" style="width:100%; border:1px solid #eee;">
            <p style="margin-top:20px;">Today's exclusive promo!</p>
            <div class="price-tag">Rp <?= number_format($item['original_price'], 0, ',', '.') ?></div>
        <?php else: ?>
            <p>Belum ada produk yang ditambahkan.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>