<?php 
include '../koneksi.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->execute([$_POST['name']]);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        input[type="text"] { width: 100%; padding: 12px; margin: 15px 0; border: 1px solid #ddd; }
    </style>
</head>
<body>

<header class="main-header">
    <h1>X PIONEER 1'S PRODUCTS</h1>
</header>

<div class="container">
    <div class="nav-gold-box">
        <a href="index.php" class="btn-back">← CANCEL & BACK TO LIST</a>
    </div>

    <div class="gold-box">
        <h2 style="margin-top:0;">ADD NEW CATEGORY</h2>
        <form method="POST">
            <label style="font-family: Arial; font-size: 13px; font-weight: bold;">CATEGORY NAME</label>
            <input type="text" name="name" placeholder="e.g. Electronics, Fashion..." required>
            <button type="submit" class="btn-gold-action">SAVE CATEGORY</button>
        </form>
    </div>
</div>

</body>
</html>