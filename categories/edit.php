<?php 
include '../koneksi.php'; 
$id = $_GET['id'];
$s = $pdo->prepare("SELECT * FROM categories WHERE id_categories = ?");
$s->execute([$id]);
$data = $s->fetch();

if($_POST){
    $pdo->prepare("UPDATE categories SET name=? WHERE id_categories=?")->execute([$_POST['name'], $id]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <form method="POST">
        <input type="text" name="name" value="<?= $data['name'] ?>">
        <button type="submit">Update</button>
    </form>
</div>
</body>
</html>