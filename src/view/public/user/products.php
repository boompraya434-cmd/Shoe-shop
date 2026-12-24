<?php
/** @var array<int, array<string, mixed>> $products */
/** @var array<int, array<string, mixed>> $categories */
/** @var int|null $categoryId */
/** @var string $search */
/** @var float|null $minPrice */
/** @var float|null $maxPrice */
/** @var string $sort */
/** @var int $page */
/** @var int $pages */
/** @var int $total */
?>
<section class="page-header">
    <span class="eyebrow">OUR COLLECTION</span>
    <h1>สินค้าทั้งหมด</h1>
</section>
<section class="catalog-layout">
    <aside class="filters">
        <form method="get" class="filter-form">
            <input type="hidden" name="r" value="products">
            <h3>ค้นหาและกรอง</h3>
            <input type="text" name="search" placeholder="ค้นหาสินค้า" value="<?= htmlspecialchars($search ?? '') ?>">
            <input type="number" name="min" min="0" placeholder="ราคาต่ำสุด" value="<?= htmlspecialchars((string) ($minPrice ?? '')) ?>">
            <input type="number" name="max" min="0" placeholder="ราคาสูงสุด" value="<?= htmlspecialchars((string) ($maxPrice ?? '')) ?>">
            <select name="sort">
                <option value="latest" <?= ($sort ?? '') === 'latest' ? 'selected' : '' ?>>สินค้าล่าสุด</option>
                <option value="price-low" <?= ($sort ?? '') === 'price-low' ? 'selected' : '' ?>>ราคาต่ำไปสูง</option>
                <option value="price-high" <?= ($sort ?? '') === 'price-high' ? 'selected' : '' ?>>ราคาสูงไปต่ำ</option>
                <option value="name" <?= ($sort ?? '') === 'name' ? 'selected' : '' ?>>ชื่อสินค้า</option>
            </select>
            <button class="button" type="submit">ค้นหา</button>
            <a class="clear-filter" href="?r=products">ล้างตัวกรอง</a>
        </form>
        <h3>หมวดหมู่</h3>
        <a class="<?= $categoryId === null ? 'active' : '' ?>" href="?r=products">ทั้งหมด</a>
        <?php foreach ($categories as $category): ?>
            <a class="<?= $categoryId === (int) $category['id'] ? 'active' : '' ?>" href="?r=products&category=<?= $category['id'] ?>">
                <?= htmlspecialchars($category['name']) ?>
            </a>
        <?php endforeach; ?>
    </aside>
    <div class="product-grid">
        <p class="result-count">พบ <?= (int) $total ?> รายการ</p>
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
        <?php if (($pages ?? 1) > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                    <a class="<?= $i === $page ? 'active' : '' ?>" href="?r=products&category=<?= $categoryId ?>&search=<?= urlencode($search) ?>&min=<?= urlencode((string) $minPrice) ?>&max=<?= urlencode((string) $maxPrice) ?>&sort=<?= urlencode($sort) ?>&page=<?= $i ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
