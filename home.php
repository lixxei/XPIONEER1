<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photo Gallery - X Pioneer</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #fff; }

        /* Grid khusus foto saja */
        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px; /* Jarak antar foto lebih rapat */
            padding: 30px 0;
        }

        /* Container Foto */
        .photo-item {
            position: relative;
            overflow: hidden;
            border: 2px solid #eee;
            aspect-ratio: 1 / 1; /* Membuat foto jadi kotak sempurna */
            transition: border-color 0.3s;
        }

        .photo-item:hover {
            border-color: #c9a031; /* Warna emas saat hover */
        }

        .photo-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Foto akan memenuhi kotak tanpa gepeng */
            transition: transform 0.5s ease;
        }

        .photo-item:hover img {
            transform: scale(1.1); /* Efek zoom saat hover */
        }

        /* Overlay Emas (Muncul saat Hover) */
        .photo-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(201, 160, 49, 0.9); /* Warna emas transparan */
            color: #fff;
            padding: 10px;
            text-align: center;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .photo-item:hover .photo-overlay {
            transform: translateY(0);
        }

        .photo-overlay h4 {
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 14px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<header class="main-header">
    <h1>X PIONEER 1'S GALLERY</h1>
    <nav>
        <a href="index.php">DASHBOARD</a>
        <a href="home.php">GALLERY VIEW</a>
        <a href="categories/index.php">MANAGE CATEGORIES</a>
        <a href="products/index.php">MANAGE PRODUCTS</a>
    </nav>
</header>

<div class="container">
    <div class="nav-gold-box" style="margin-top: 20px;">
        <a href="index.php" class="btn-back">← Back to Dashboard</a>
    </div>

    <div class="photo-grid">
        <?php
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id_product DESC");
        while($row = $stmt->fetch()): ?>
            <div class="photo-item">
                <img src="<?= !empty($row['image_url']) ? $row['image_url'] : 'https://via.placeholder.com/400' ?>" alt="Product Photo">
                
                <div class="photo-overlay">
                    <h4><?= htmlspecialchars($row['title']) ?></h4>
                    <small>Rp <?= number_format($row['original_price'], 0, ',', '.') ?></small>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

</body>
</html>