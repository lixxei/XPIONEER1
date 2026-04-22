<?php 
include 'koneksi.php'; 

// Ambil daftar kategori untuk dropdown
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cat = $_POST['id_category'];
    $title  = $_POST['title'];
    $price  = $_POST['original_price'];
    $image  = $_POST['image_url'];

    $stmt = $pdo->prepare("INSERT INTO products (id_category, title, original_price, image_url) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_cat, $title, $price, $image]);
    header("Location: products_index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Tambah Produk</h2>
    <form method="POST">
        <label>Kategori:</label><br>
        <select name="id_category" required style="padding:10px; width:100%; margin-bottom:10px;">
            <?php foreach($categories as $c): ?>
                <option value="<?php echo $c['id_categories']; ?>"><?php echo $c['name']; ?></option>
            <?php endforeach; ?>
        </select>

        <label>Judul Produk:</label><br>
        <input type="text" name="title" required style="padding:10px; width:100%; margin-bottom:10px;">

        <label>Harga (Angka saja):</label><br>
        <input type="number" name="original_price" required style="padding:10px; width:100%; margin-bottom:10px;">

        <label>URL Gambar:</label><br>
        <input type="text" name="image_url" placeholder="http://... " style="padding:10px; width:100%; margin-bottom:20px;">

        <button type="submit" class="tag" style="padding:10px 20px; cursor:pointer;">Simpan Produk</button>
    </form>
</div>
</body>
</html>