<section class="admin-layout">
    <aside class="admin-nav">
        <h2>จัดการร้านค้า</h2>
        <a href="./">ภาพรวม</a><a href="./?r=products">สินค้า</a>
        <a href="./?r=categories">หมวดหมู่</a>
        <a href="./?r=users">ผู้ใช้งาน</a><a class="active" href="./?r=orders">คำสั่งซื้อ</a>
    </aside>
    <div class="admin-content">
        <section class="page-header"><span class="eyebrow">ORDERS</span><h1>คำสั่งซื้อและการจัดส่ง</h1></section>
        <section class="table-card">
            <table>
                <thead><tr><th>เลขที่</th><th>ลูกค้า</th><th>ยอดรวม</th><th>วันที่</th><th>สถานะ</th><th></th></tr></thead>
                <tbody>
                <?php $orders = $orders ?? []; foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td><td><?= htmlspecialchars($order['customer_name']) ?></td>
                        <td><?= number_format((float) $order['total']) ?> บาท</td>
                        <td><?= htmlspecialchars(substr($order['created_at'], 0, 10)) ?></td>
                        <td><span class="status"><?= htmlspecialchars($order['status']) ?></span></td>
                        <td>
                            <form method="post" class="status-form">
                                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                <select name="status">
                                    <?php foreach (['รออนุมัติ', 'อนุมัติแล้ว', 'กำลังจัดส่ง', 'จัดส่งแล้ว', 'ยกเลิก'] as $status): ?>
                                        <option <?= $order['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit">บันทึก</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
