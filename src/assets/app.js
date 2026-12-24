document.documentElement.classList.add('js');

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                revealObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.12 }
);

document.querySelectorAll('.section, .product-card, .category-card, .auth-card, .cart-item, .summary, .table-card, .stat-card, .admin-form, .detail-layout')
    .forEach((element) => {
        element.classList.add('reveal');
        revealObserver.observe(element);
    });

document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
        const submit = form.querySelector('[type="submit"]');
        if (submit) {
            submit.classList.add('is-loading');
            submit.setAttribute('aria-busy', 'true');
        }
    });
});

const cartLink = document.querySelector('.cart-link');
if (cartLink) {
    cartLink.addEventListener('click', () => cartLink.classList.add('cart-pop'));
    cartLink.addEventListener('animationend', () => cartLink.classList.remove('cart-pop'));
}

document.querySelectorAll('a, button, input, select, textarea').forEach((element) => {
    element.addEventListener('pointerdown', () => element.classList.add('pressed'));
    element.addEventListener('pointerup', () => element.classList.remove('pressed'));
    element.addEventListener('pointerleave', () => element.classList.remove('pressed'));
});

