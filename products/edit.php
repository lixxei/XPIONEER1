<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id_product = ?");
$stmt->execute([$id]);
$prod = $stmt->fetch();

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $price = $_POST['original_price'];
    $image = $_POST['image_url'];
    $cat   = $_POST['id_category'];

    $update = $pdo->prepare("UPDATE products SET title=?, original_price=?, image_url=?, id_category=? WHERE id_product=?");
    $update->execute([$title, $price, $image, $cat, $id]);
    header("Location: products_index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Produk</h2>
    <form method="POST">
        <label>Kategori:</label><br>
        <select name="id_category" style="padding:10px; width:100%; margin-bottom:10px;">
            <?php foreach($categories as $c): ?>
                <option value="<?php echo $c['id_categories']; ?>" <?php echo ($c['id_categories'] == $prod['id_category']) ? 'selected' : ''; ?>>
                    <?php echo $c['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Judul:</label><br>
        <input type="text" name="title" value="<?php echo $prod['title']; ?>" style="padding:10px; width:100%; margin-bottom:10px;">

        <label>Harga:</label><br>
        <input type="number" name="original_price" value="<?php echo $prod['original_price']; ?>" style="padding:10px; width:100%; margin-bottom:10px;">

        <label>URL Gambar:</label><br>
        <input type="text" name="image_url" value="<?php echo $prod['image_url']; ?>" style="padding:10px; width:100%; margin-bottom:20px;">

        <button type="submit" class="tag">Update Produk</button>
    </form>
</div>
</body>
</html>