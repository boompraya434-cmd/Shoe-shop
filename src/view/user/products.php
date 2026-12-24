<section class="page-header">
    <span class="eyebrow">OUR COLLECTION</span>
    <h1>สินค้าทั้งหมด</h1>
</section>
<section class="catalog-layout">
    <aside class="filters">
        <h3>หมวดหมู่</h3>
        <a class="<?= $categoryId === null ? 'active' : '' ?>" href="?r=products">ทั้งหมด</a>
        <?php foreach ($categories as $category): ?>
            <a class="<?= $categoryId === (int) $category['id'] ? 'active' : '' ?>" href="?r=products&category=<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <div class="product-grid">
        <?php if (!$products): ?>
            <p class="empty">ไม่พบสินค้าในหมวดหมู่นี้</p>
        <?php endif; ?>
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
