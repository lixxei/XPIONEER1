<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM categories WHERE id_categories = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

$stmtProd = $pdo->prepare("SELECT * FROM products WHERE id_category = ?");
$stmtProd->execute([$id]);
$prods = $stmtProd->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>View Kategori</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Kategori: <?php echo $cat['name']; ?></h1>
    <h3>Daftar Produk Terkait:</h3>
    <ul>
        <?php foreach($prods as $p): ?>
            <li><?php echo $p['title']; ?> - Rp <?php echo number_format($p['original_price'],0,',','.'); ?></li>
        <?php endforeach; ?>
    </ul>
    <a href="categories_index.php">Kembali</a>
</div>
</body>
</html>