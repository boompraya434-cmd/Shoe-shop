</main>
<footer>
    <div>
        <strong>SHOESHOP</strong>
        <p>รองเท้าที่ใช่ สำหรับทุกการเดินทาง</p>
    </div>
    <p>© <?= date('Y') ?> Shoe Shop</p>
</footer>
<script>
    document.querySelectorAll('.product-card, .category-card, .stat-card, .cart-item').forEach((element, index) => {
        element.animate(
            [
                { opacity: 0, transform: 'translateY(18px)' },
                { opacity: 1, transform: 'translateY(0)' }
            ],
            {
                duration: 450,
                delay: Math.min(index * 70, 350),
                easing: 'cubic-bezier(.2,.8,.2,1)',
                fill: 'both'
            }
        );
    });

    const hero = document.querySelector('.hero');
    const heroShoe = document.querySelector('.hero-shoe');
    if (hero && heroShoe && window.matchMedia('(pointer:fine)').matches) {
        hero.addEventListener('mousemove', (event) => {
            const rect = hero.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            heroShoe.style.transform = `translate(${x * 18}px, ${y * 12}px) rotateY(${x * 12}deg) rotateX(${y * -8}deg)`;
        });
        hero.addEventListener('mouseleave', () => {
            heroShoe.style.transform = '';
        });
    }

    document.querySelectorAll('.product-card, .category-card').forEach((card) => {
        if (!window.matchMedia('(pointer:fine)').matches) return;
        card.addEventListener('mousemove', (event) => {
            const rect = card.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width - 0.5;
            const y = (event.clientY - rect.top) / rect.height - 0.5;
            card.style.transform = `translateY(-8px) perspective(900px) rotateX(${y * -5}deg) rotateY(${x * 7}deg)`;
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = '';
        });
    });
</script>
</body>
</html>
