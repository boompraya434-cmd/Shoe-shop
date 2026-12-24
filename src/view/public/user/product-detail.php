<section class="detail-layout">
    <div class="detail-image"><?= htmlspecialchars($product['image'] ?: '👟') ?></div>
    <div class="detail-info">
        <span class="eyebrow"><?= htmlspecialchars($product['category_name'] ?: '') ?></span>
        <h1><?= htmlspecialchars($product['name']) ?></h1>
        <strong class="detail-price"><?= number_format((float) $product['price']) ?> บาท</strong>
        <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
        <p class="stock">เลือกไซส์และจำนวนที่ต้องการ</p>
        <?php if ((int) $product['stock'] > 0): ?>
            <form method="post" action="?r=cart" class="add-cart">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <label>ไซส์
                    <select name="size" class="size-select" required>
                        <option value="">เลือกไซส์</option>
                        <?php foreach ($sizes as $size): ?>
                            <option value="<?= htmlspecialchars($size['size']) ?>">
                                <?= htmlspecialchars($size['size']) ?> (เหลือ <?= (int) $size['stock'] ?> คู่)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>จำนวน
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int) $product['stock'] ?>">
                </label>
                <button class="button" type="submit">เพิ่มลงตะกร้า</button>
            </form>
        <?php else: ?>
            <button class="button" disabled>สินค้าหมด</button>
        <?php endif; ?>
    </div>
</section>
