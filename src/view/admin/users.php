<section class="admin-layout">
    <aside class="admin-nav">
        <h2>จัดการร้านค้า</h2>
        <a href="?r=admin">ภาพรวม</a><a href="?r=admin-products">สินค้า</a>
        <a href="?r=admin-categories">หมวดหมู่</a>
        <a class="active" href="?r=admin-users">ผู้ใช้งาน</a><a href="?r=admin-orders">คำสั่งซื้อ</a>
    </aside>
    <div class="admin-content">
        <section class="page-header"><span class="eyebrow">MEMBERS</span><h1>จัดการผู้ใช้งาน</h1></section>
        <section class="table-card">
            <table>
                <thead><tr><th>ID</th><th>ชื่อ</th><th>อีเมล</th><th>สิทธิ์</th><th>วันที่สมัคร</th></tr></thead>
                <tbody>
                <?php $users = $users ?? []; ?>
                <?php foreach ($users as $user): ?>
                    <tr><td>#<?= $user['id'] ?></td><td><?= htmlspecialchars($user['name']) ?></td><td><?= htmlspecialchars($user['email']) ?></td><td><?= htmlspecialchars($user['role']) ?></td><td><?= htmlspecialchars(substr($user['created_at'], 0, 10)) ?></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
