<?php
/** @var array<string, mixed> $profile */
/** @var string $error */
?>
<section class="auth-card profile-card">
    <span class="eyebrow">MY ACCOUNT</span>
    <h1>แก้ไขโปรไฟล์</h1>
    <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>ชื่อผู้ใช้
            <input type="text" name="name" value="<?= htmlspecialchars($profile['name'] ?? '') ?>" required>
        </label>
        <label>อีเมล
            <input type="email" name="email" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" required>
        </label>
        <hr>
        <label>รหัสผ่านเดิม
            <input type="password" name="current_password" placeholder="กรอกเฉพาะเมื่อต้องการเปลี่ยนรหัสผ่าน">
        </label>
        <label>รหัสผ่านใหม่
            <input type="password" name="new_password" minlength="6" placeholder="อย่างน้อย 6 ตัวอักษร">
        </label>
        <button class="button" type="submit">บันทึกข้อมูล</button>
    </form>
</section>
