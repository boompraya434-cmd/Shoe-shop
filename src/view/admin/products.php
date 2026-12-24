<section class="admin-layout">
    <aside class="admin-nav">
        <h2>จัดการร้านค้า</h2>
        <a href="./">ภาพรวม</a><a class="active" href="./?r=products">สินค้า</a>
        <a href="./?r=categories">หมวดหมู่</a>
        <a href="./?r=users">ผู้ใช้งาน</a><a href="./?r=orders">คำสั่งซื้อ</a>
    </aside>
    <div class="admin-content">
        <section class="page-header"><span class="eyebrow">MANAGE</span><h1>จัดการสินค้า</h1></section>
        <form class="admin-form" method="post" action="./?r=product-save" enctype="multipart/form-data">
            <input type="hidden" name="id" id="product-id" value="0">
            <label>ชื่อสินค้า<input name="name" id="product-name" required></label>
            <label>หมวดหมู่
                <select name="category_id" id="product-category">
                    <?php foreach ($categories ?? [] as $category): ?><option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option><?php endforeach; ?>
                </select>
            </label>
            <label>ราคา<input type="number" name="price" id="product-price" min="0" step="0.01" required></label>
            <label>จำนวนสินค้า<input type="number" name="stock" id="product-stock" min="0" required></label>
            <label>ไอคอน / รูป<input name="image" id="product-image" placeholder="👟"></label>
            <label>อัปโหลดรูป<input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"></label>
            <label class="full">ไซส์รองเท้า <input name="sizes" placeholder="36,37,38,39,40,41,42,43"></label>
            <label class="full">รายละเอียด<textarea name="description" id="product-description" rows="3"></textarea></label>
            <button class="button" type="submit">บันทึกสินค้า</button>
        </form>
        <section class="table-card">
            <table>
                <thead><tr><th>สินค้า</th><th>หมวดหมู่</th><th>ราคา</th><th>คงเหลือ</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars($product['image'] ?: '👟') ?> <?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['category_name'] ?: '-') ?></td>
                        <td><?= number_format((float) $product['price']) ?> บาท</td>
                        <td><?= $product['stock'] ?></td>
                        <td><a href="./?r=product-delete&id=<?= $product['id'] ?>" onclick="return confirm('ลบสินค้านี้หรือไม่?')">ลบ</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
