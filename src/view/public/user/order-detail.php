<section class="page-header">
    <span class="eyebrow">ORDER #<?= $order['id'] ?></span>
    <h1>รายละเอียดคำสั่งซื้อ</h1>
</section>
<section class="order-detail">
    <div class="table-card">
        <h3>สถานะ: <span class="status"><?= htmlspecialchars($order['status']) ?></span></h3>
        <table>
            <thead><tr><th>สินค้า</th><th>ไซส์</th><th>ราคา</th><th>จำนวน</th><th>รวม</th></tr></thead>
            <tbody>
            <?php foreach ($order['items'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['product_name']) ?></td>
                    <td><?= !empty($item['size']) ? htmlspecialchars($item['size']) : '-' ?></td>
                    <td><?= number_format((float) $item['price']) ?> บาท</td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format((float) $item['price'] * $item['quantity']) ?> บาท</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <aside class="summary">
        <h3>ที่อยู่จัดส่ง</h3>
        <p><strong><?= htmlspecialchars($order['customer_name']) ?></strong><br><?= htmlspecialchars($order['customer_phone']) ?><br><?= nl2br(htmlspecialchars($order['address'])) ?></p>
        <hr>
        <div class="summary-total"><span>ยอดรวม</span><strong><?= number_format((float) $order['total']) ?> บาท</strong></div>
    </aside>
</section>
