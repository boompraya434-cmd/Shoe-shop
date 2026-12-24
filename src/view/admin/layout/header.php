<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Shoe Shop</title>
    <link rel="stylesheet" href="/assets/style.css">
    <script src="/assets/app.js" defer></script>
</head>
<body>
<header class="topbar admin-topbar">
    <a class="brand" href="./"><span>SHOE</span>SHOP <small>ADMIN</small></a>
    <nav>
        <a href="./">ภาพรวม</a>
        <a href="./?r=products">สินค้า</a>
        <a href="./?r=orders">คำสั่งซื้อ</a>
        <a href="/index.php?r=home">ไปหน้าร้าน</a>
        <a href="/index.php?r=logout">ออกจากระบบ</a>
    </nav>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
<?php unset($_SESSION['flash']); endif; ?>
