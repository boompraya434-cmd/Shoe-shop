<?php
/** @var float|int $cartTotal */
?>
<section class="page-header">
    <span class="eyebrow">YOUR BAG</span>
    <h1>ตะกร้าสินค้า</h1>
</section>
<section class="cart-layout">
    <div class="cart-items">
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="empty-cart">
                <span>👟</span>
                <h2>ตะกร้าของคุณว่างอยู่</h2>
                <a class="button" href="?r=products">เลือกซื้อสินค้า</a>
            </div>
        <?php else: ?>
            <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                <article class="cart-item">
                    <div class="cart-thumb"><?= htmlspecialchars($item['image'] ?: '👟') ?></div>
                    <div class="cart-name">
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <?php if (!empty($item['size'])): ?><small>ไซส์ <?= htmlspecialchars($item['size']) ?></small><?php endif; ?>
                        <strong><?= number_format($item['price']) ?> บาท</strong>
                    </div>
                    <form method="post" action="?r=cart-update" class="quantity-form">
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                        <input type="hidden" name="cart_key" value="<?= htmlspecialchars((string) $key) ?>">
                        <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1">
                        <button type="submit">อัปเดต</button>
                    </form>
                    <a class="remove" href="?r=cart-remove&cart_key=<?= urlencode((string) $key) ?>">ลบ</a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($_SESSION['cart'])): ?>
        <aside class="summary">
            <h3>สรุปคำสั่งซื้อ</h3>
            <div><span>ยอดรวมสินค้า</span><strong><?= number_format($cartTotal) ?> บาท</strong></div>
            <div><span>ค่าจัดส่ง</span><strong>ฟรี</strong></div>
            <hr>
            <div class="summary-total"><span>ยอดชำระ</span><strong><?= number_format($cartTotal) ?> บาท</strong></div>
            <a class="button" href="?r=checkout">ดำเนินการสั่งซื้อ</a>
        </aside>
    <?php endif; ?>
</section>
