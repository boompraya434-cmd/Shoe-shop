<section class="auth-card">
    <span class="eyebrow">JOIN SHOESHOP</span>
    <h1>สมัครสมาชิก</h1>
    <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>ชื่อผู้ใช้<input type="text" name="name" required></label>
        <label>อีเมล<input type="email" name="email" required></label>
        <label>รหัสผ่าน<input type="password" name="password" minlength="6" required></label>
        <button class="button" type="submit">สร้างบัญชี</button>
    </form>
    <p class="auth-switch">มีบัญชีอยู่แล้ว? <a href="?r=login">เข้าสู่ระบบ</a></p>
</section>
