<section class="auth-card">
    <span class="eyebrow">WELCOME BACK</span>
    <h1>เข้าสู่ระบบ</h1>
    <?php if (!empty($_GET['registered'])): ?><div class="success">สมัครสมาชิกสำเร็จ กรุณาเข้าสู่ระบบ</div><?php endif; ?>
    <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>อีเมล<input type="email" name="email" required></label>
        <label>รหัสผ่าน<input type="password" name="password" required></label>
        <button class="button" type="submit">เข้าสู่ระบบ</button>
    </form>
    <p class="auth-switch">ยังไม่มีบัญชี? <a href="?r=register">สมัครสมาชิก</a></p>
</section>
