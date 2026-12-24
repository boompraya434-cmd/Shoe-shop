<section class="page-header">
    <span class="eyebrow">ORDER HISTORY</span>
    <h1>คำสั่งซื้อของฉัน</h1>
</section>
<section class="table-card">
    <?php if (!$orders): ?>
        <p class="empty">ยังไม่มีคำสั่งซื้อ</p>
    <?php else: ?>
        <table>
            <thead><tr><th>เลขที่</th><th>ลูกค้า</th><th>ยอดรวม</th><th>สถานะ</th><th>วันที่</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= number_format((float) $order['total']) ?> บาท</td>
                    <td><span class="status"><?= htmlspecialchars($order['status']) ?></span></td>
                    <td><?= htmlspecialchars(substr($order['created_at'], 0, 10)) ?></td>
                    <td><a href="?r=order-detail&id=<?= $order['id'] ?>">ดูรายละเอียด</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
