<section class="hero">
    <div>
        <span class="eyebrow">NEW COLLECTION 2026</span>
        <h1>ก้าวไปให้ไกล<br>ในแบบของคุณ</h1>
        <p>รวมรองเท้าสุดพิเศษสำหรับการใช้งานทุกสไตล์</p>
        <a class="button" href="?r=products">ช้อปเลย</a>
    </div>
    <div class="hero-shoe">👟</div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">SHOP BY STYLE</span>
            <h2>หมวดหมู่สินค้า</h2>
        </div>
    </div>
    <div class="category-grid">
        <?php foreach (($categories ?? []) as $category): ?>
            <a class="category-card" href="?r=products&category=<?= $category['id'] ?>">
                <span>👟</span>
                <strong><?= htmlspecialchars($category['name']) ?></strong>
                <small>ดูสินค้า →</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">BEST SELLERS</span>
            <h2>สินค้าขายดี</h2>
        </div>
        <a href="?r=products">ดูทั้งหมด →</a>
    </div>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <a class="product-image" href="?r=product&id=<?= $product['id'] ?>">
                    <span><?= htmlspecialchars($product['image'] ?: '👟') ?></span>
                </a>
                <span class="product-category"><?= htmlspecialchars($product['category_name'] ?: '') ?></span>
                <h3><a href="?r=product&id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                <div class="product-bottom">
                    <strong><?= number_format((float) $product['price']) ?> บาท</strong>
                    <form method="post" action="?r=cart">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button type="submit">+</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
