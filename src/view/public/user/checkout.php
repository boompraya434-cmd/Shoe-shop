<?php
/** @var string $error */
/** @var float|int $cartTotal */
?>
<section class="page-header">
    <span class="eyebrow">CHECKOUT</span>
    <h1>ข้อมูลการจัดส่ง</h1>
</section>
<section class="checkout-layout">
    <form class="checkout-form" method="post">
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <label>ชื่อผู้รับ<input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?>" required></label>
        <label>เบอร์โทรศัพท์<input type="text" name="phone" required></label>
        <label>ที่อยู่จัดส่ง<textarea name="address" rows="5" required></textarea></label>
        <label>ช่องทางชำระเงิน
            <select><option>เก็บเงินปลายทาง</option><option>โอนผ่านธนาคาร</option></select>
        </label>
        <button class="button" type="submit">ยืนยันคำสั่งซื้อ</button>
    </form>
    <aside class="summary">
        <h3>ยอดชำระเงิน</h3>
        <div class="summary-total"><span>รวมทั้งสิ้น</span><strong><?= number_format($cartTotal) ?> บาท</strong></div>
    </aside>
</section>
