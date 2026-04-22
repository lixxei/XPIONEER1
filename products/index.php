<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Products - X Pioneer</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header class="main-header">
    <h1>X PIONEER 1'S PRODUCTS</h1>
    <nav>
        <a href="../index.php">DASHBOARD</a>
        <a href="../home.php">GALLERY</a>
        <a href="../categories/index.php">CATEGORIES</a>
        <a href="index.php">PRODUCTS</a>
    </nav>
</header>

<div class="container">
    <div class="nav-gold-box">
        <a href="../index.php" class="btn-back">← Back to Dashboard</a>
        <div style="font-family: Arial; font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 1px;">
            Inventory System / **Products**
        </div>
    </div>

    <div class="gold-box">
        <h2>Product Collection</h2>
        <p style="font-family: Arial; color: #666; font-size: 14px; margin-bottom: 30px;">
            Kelola daftar inventaris produk X Pioneer 1 di sini.
        </p>
        
        <a href="add.php" class="btn-action" style="padding: 12px 25px; font-size: 13px;">+ Add New Product</a>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th style="text-align:right;">Management</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT * FROM products ORDER BY id_product DESC");
                while($row = $stmt->fetch()): ?>
                <tr>
                    <td>#<?= $row['id_product'] ?></td>
                    <td style="font-weight:bold; letter-spacing: 0.5px;"><?= htmlspecialchars($row['title']) ?></td>
                    <td style="color:#c9a031; font-weight:bold;">Rp <?= number_format($row['original_price'], 0, ',', '.') ?></td>
                    <td style="text-align:right;">
                        <a href="edit.php?id=<?= $row['id_product'] ?>" style="color:#000; text-decoration:none; margin-right:15px;">Edit</a>
                        <a href="delete.php?id=<?= $row['id_product'] ?>" style="color:red; text-decoration:none;" onclick="return confirm('Hapus?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>