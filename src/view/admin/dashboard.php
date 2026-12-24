<?php
/** @var array{sales: float|int, order_count: int} $summary */
/** @var int $productCount */
/** @var int $userCount */
/** @var array<int, array<string, mixed>> $dashboardOrders */
?>
<section class="admin-layout">
    <aside class="admin-nav">
        <h2>จัดการร้านค้า</h2>
        <a class="active" href="?r=admin">ภาพรวม</a>
        <a href="?r=admin-products">สินค้า</a>
        <a href="?r=admin-categories">หมวดหมู่</a>
        <a href="?r=admin-users">ผู้ใช้งาน</a>
        <a href="?r=admin-orders">คำสั่งซื้อ</a>
        <a href="?r=home">ไปหน้าเว็บ</a>
    </aside>
    <div class="admin-content">
        <section class="page-header">
            <span class="eyebrow">ADMIN DASHBOARD</span>
            <h1>ภาพรวมร้านค้า</h1>
        </section>
        <div class="stat-grid">
            <div class="stat-card"><span>ยอดขาย</span><strong><?= number_format((float) $summary['sales']) ?> ฿</strong></div>
            <div class="stat-card"><span>คำสั่งซื้อ</span><strong><?= $summary['order_count'] ?></strong></div>
            <div class="stat-card"><span>สินค้า</span><strong><?= $productCount ?></strong></div>
            <div class="stat-card"><span>ผู้ใช้งาน</span><strong><?= $userCount ?></strong></div>
        </div>
        <section class="table-card">
            <h3>คำสั่งซื้อล่าสุด</h3>
            <table>
                <thead><tr><th>เลขที่</th><th>ลูกค้า</th><th>ยอดรวม</th><th>สถานะ</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($dashboardOrders, 0, 5) as $order): ?>
                    <tr><td>#<?= $order['id'] ?></td><td><?= htmlspecialchars($order['customer_name']) ?></td><td><?= number_format((float) $order['total']) ?> บาท</td><td><span class="status"><?= htmlspecialchars($order['status']) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
