<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header class="main-header">
    <h1>X PIONEER 1'S PRODUCTS</h1>
    <nav>
        <a href="../index.php">DASHBOARD</a>
        <a href="../home.php">GALLERY VIEW</a>
        <a href="index.php">MANAGE CATEGORIES</a>
        <a href="../products/index.php">MANAGE PRODUCTS</a>
    </nav>
</header>

<div class="container">
    <div class="nav-gold-box">
        <a href="../index.php" class="btn-back">← BACK TO DASHBOARD</a>
        <span style="margin-left: 15px; color: #ccc;">|</span>
        <span style="margin-left: 15px; font-family: Arial; font-size: 12px; color: #888;">ADMIN / CATEGORY MANAGEMENT</span>
    </div>

    <div class="gold-box">
        <h2 style="margin-top:0; letter-spacing: 1px;">CATEGORY LIST</h2>
        <p style="font-family: Arial; font-size: 13px; color: #666;">Kelola kategori produk untuk mengatur tampilan galeri.</p>
        <br>
        <a href="add.php" class="btn-gold-action">+ ADD NEW CATEGORY</a>
        
        <table>
            <tr>
                <th>ID</th>
                <th>CATEGORY NAME</th>
                <th style="text-align:right;">ACTIONS</th>
            </tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM categories ORDER BY id_categories DESC");
            while($row = $stmt->fetch()): ?>
            <tr>
                <td><?= $row['id_categories'] ?></td>
                <td style="font-weight:bold;"><?= htmlspecialchars($row['name']) ?></td>
                <td style="text-align:right;">
                    <a href="edit.php?id=<?= $row['id_categories'] ?>" style="color:#c9a031; text-decoration:none; font-weight:bold;">Edit</a>
                    <span style="color:#ddd; margin: 0 10px;">|</span>
                    <a href="delete.php?id=<?= $row['id_categories'] ?>" style="color:red; text-decoration:none;">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

</body>
</html>