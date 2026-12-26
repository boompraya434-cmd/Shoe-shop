<section class="hero">
    <div class="hero-copy">
        <span class="eyebrow">NEW COLLECTION 2026</span>
        <h1>ก้าวไปให้ไกล<br>ในแบบของคุณ</h1>
        <p>รวมรองเท้าสุดพิเศษสำหรับการใช้งานทุกสไตล์</p>
        <div class="hero-actions">
            <a class="button" href="?r=products">ช้อปเลย</a>
            <span class="hero-note"><b>2026</b><small>NEW DROP</small></span>
        </div>
    </div>
    <div class="hero-stage" aria-label="รองเท้าคอลเลกชันใหม่">
        <div class="stage-ring"></div>
        <div class="hero-shoe">
            <svg viewBox="0 0 520 300" role="img" aria-label="รองเท้า 3 มิติ">
                <defs>
                    <linearGradient id="shoeUpper" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#fafafa"/>
                        <stop offset=".55" stop-color="#d9d9dd"/>
                        <stop offset="1" stop-color="#b9b9c0"/>
                    </linearGradient>
                    <linearGradient id="shoeSide" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#ffb199"/>
                        <stop offset=".48" stop-color="#ff7a58"/>
                        <stop offset="1" stop-color="#e94f2f"/>
                    </linearGradient>
                    <filter id="shoeShadow" x="-30%" y="-30%" width="160%" height="180%">
                        <feDropShadow dx="0" dy="24" stdDeviation="18" flood-color="#171719" flood-opacity=".18"/>
                    </filter>
                </defs>
                <g filter="url(#shoeShadow)" transform="translate(18 10) rotate(-8 260 150)">
                    <path d="M92 194 C130 184 178 148 213 100 C230 77 251 66 272 72 L305 84 C324 91 337 111 348 136 L381 148 C430 165 460 193 454 218 C447 242 409 247 360 244 L148 235 C96 233 68 215 92 194Z" fill="url(#shoeUpper)"/>
                    <path d="M92 194 C132 182 176 159 213 100 C195 151 170 193 137 220 L92 194Z" fill="#ededf0"/>
                    <path d="M137 220 C210 229 353 232 454 218 C447 242 409 247 360 244 L148 235 C123 234 104 228 137 220Z" fill="url(#shoeSide)"/>
                    <path d="M273 84 C308 97 315 136 330 158 L257 151 C252 128 261 104 273 84Z" fill="#232326"/>
                    <path d="M304 91 L336 104 L322 125 L283 113Z" fill="#424248"/>
                    <path d="M334 126 C354 131 365 139 374 151 L346 161Z" fill="#ff9b80"/>
                    <g fill="none" stroke="#77777f" stroke-width="10" stroke-linecap="round">
                        <path d="M278 126 L337 145"/>
                        <path d="M268 144 L328 162"/>
                        <path d="M261 162 L318 178"/>
                    </g>
                    <g fill="#fff">
                        <circle cx="278" cy="126" r="7"/>
                        <circle cx="337" cy="145" r="7"/>
                        <circle cx="268" cy="144" r="7"/>
                        <circle cx="328" cy="162" r="7"/>
                        <circle cx="261" cy="162" r="7"/>
                        <circle cx="318" cy="178" r="7"/>
                    </g>
                    <path d="M148 234 C230 240 375 246 432 236 L432 252 C367 263 214 257 143 249Z" fill="#f7f7f8"/>
                </g>
            </svg>
        </div>
        <span class="stage-label"><b>NEW</b><small>DROP 01</small></span>
    </div>
</section>

<aside class="feature-strip" aria-label="ข้อเสนอพิเศษ">
    <div><span>01</span><p><b>ส่งฟรี</b><small>ทั่วประเทศ</small></p></div>
    <div><span>02</span><p><b>รีวิวจริง</b><small>จากนักเดินทาง</small></p></div>
    <div><span>03</span><p><b>รับประกัน</b><small>เปลี่ยนได้ภายใน 7 วัน</small></p></div>
</aside>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">SHOP BY STYLE</span>
            <h2>หมวดหมู่สินค้า</h2>
        </div>
    </div>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-card" href="?r=products&category=<?= $category['id'] ?>">
                <span>👟</span>
                <strong><?= htmlspecialchars($category['name']) ?></strong>
                <small>ดูสินค้า →</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">BEST SELLERS</span>
            <h2>สินค้าขายดี</h2>
        </div>
        <a href="?r=products">ดูทั้งหมด →</a>
    </div>
    <div class="product-grid">
        <?php foreach ($products as $product): ?>
            <article class="product-card">
                <a class="product-image" href="?r=product&id=<?= $product['id'] ?>">
                    <span><?= htmlspecialchars($product['image'] ?: '👟') ?></span>
                </a>
                <span class="product-category"><?= htmlspecialchars($product['category_name'] ?: '') ?></span>
                <h3><a href="?r=product&id=<?= $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></h3>
                <div class="product-bottom">
                    <strong><?= number_format((float) $product['price']) ?> บาท</strong>
                    <form method="post" action="?r=cart">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <button type="submit">+</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
