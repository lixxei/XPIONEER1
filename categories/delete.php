<?php 
include '../koneksi.php'; 
$pdo->prepare("DELETE FROM categories WHERE id_categories = ?")->execute([$_GET['id']]);
header("Location: index.php");
?>