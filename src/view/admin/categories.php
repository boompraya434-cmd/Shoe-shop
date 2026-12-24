<section class="admin-layout">
    <aside class="admin-nav">
        <h2>จัดการร้านค้า</h2>
        <a href="?r=admin">ภาพรวม</a>
        <a href="?r=admin-products">สินค้า</a>
        <a class="active" href="?r=admin-categories">หมวดหมู่</a>
        <a href="?r=admin-users">ผู้ใช้งาน</a>
        <a href="?r=admin-orders">คำสั่งซื้อ</a>
    </aside>
    <div class="admin-content">
        <section class="page-header">
            <span class="eyebrow">CATEGORY</span>
            <h1>จัดการหมวดหมู่</h1>
        </section>
        <form class="admin-form category-form" method="post" action="?r=admin-categories">
            <input type="hidden" name="id" value="0">
            <label>ชื่อหมวดหมู่
                <input type="text" name="name" required>
            </label>
            <button class="button" type="submit">เพิ่มหมวดหมู่</button>
        </form>
        <section class="table-card">
            <table>
                <thead><tr><th>รหัส</th><th>ชื่อหมวดหมู่</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>#<?= $category['id'] ?></td>
                        <td><?= htmlspecialchars($category['name']) ?></td>
                        <td><a href="?r=admin-category-delete&id=<?= $category['id'] ?>" onclick="return confirm('ลบหมวดหมู่นี้หรือไม่?')">ลบ</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
