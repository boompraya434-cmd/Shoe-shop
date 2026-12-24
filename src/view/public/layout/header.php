<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoe Shop</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<header class="topbar">
    <a class="brand" href="?r=home"><span>SHOE</span>SHOP</a>
    <nav>
        <a href="?r=home">หน้าแรก</a>
        <a href="?r=products">สินค้าทั้งหมด</a>
        <?php if (isset($_SESSION['user'])): ?>
            <?php if (isAdmin()): ?><a href="/admin/">หลังบ้าน</a><?php endif; ?>
            <a href="?r=orders">คำสั่งซื้อ</a>
            <a href="?r=profile">โปรไฟล์</a>
            <a href="?r=logout">ออกจากระบบ</a>
        <?php else: ?>
            <a href="?r=login">เข้าสู่ระบบ</a>
            <a class="nav-register" href="?r=register">สมัครสมาชิก</a>
        <?php endif; ?>
        <a class="cart-link" href="?r=cart">ตะกร้า <b><?= cartCount() ?></b></a>
    </nav>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
<?php unset($_SESSION['flash']); endif; ?>
