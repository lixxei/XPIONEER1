<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id_categories'];
    $name = $_POST['name'];

    try {
        // Query SQL Update menggunakan id_categories sesuai screenshot kamu
        $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id_categories = ?");
        $stmt->execute([$name, $id]);

        // Jika berhasil, kembali ke daftar kategori
        header("Location: categories_index.php?status=success");
    } catch (PDOException $e) {
        die("Gagal update data: " . $e->getMessage());
    }
} else {
    // Jika diakses langsung tanpa POST, tendang balik ke index
    header("Location: categories_index.php");
}
?>