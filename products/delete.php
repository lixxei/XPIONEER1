<?php 
include 'koneksi.php'; 
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM products WHERE id_product = ?");
$stmt->execute([$id]);
header("Location: products_index.php");
?>