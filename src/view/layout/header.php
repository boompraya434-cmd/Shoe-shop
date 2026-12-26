<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shoe Shop</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mitr:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        mitr: ['Mitr', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <style type="text/tailwindcss">
        @layer base {
            * { @apply box-border; }
            html { scroll-behavior: smooth; }
            body { @apply m-0 bg-[#fafafa] text-[#171719] font-mitr antialiased; background-image: radial-gradient(#dedede 0.6px, transparent 0.6px); background-size: 18px 18px; }
            a { @apply text-inherit no-underline; }
            input, textarea, select { @apply w-full rounded-xl border border-[#e4e4e7] bg-white px-4 py-3 text-[15px] outline-none transition-all duration-200; font: inherit; }
            input:focus, textarea:focus, select:focus { @apply border-[#ff5a1f] ring-4 ring-[#ff5a1f]/10; }
            th, td { @apply border-b border-[#ededed] px-4 py-4 text-left; }
        }
        @layer components {
            .topbar { @apply sticky top-0 z-50 h-[76px] max-w-[1180px] mx-auto px-6 flex items-center justify-between border-b border-black/5 bg-white/90 backdrop-blur-xl; box-shadow: 0 8px 30px rgba(23,23,25,.04); }
            .brand { @apply text-[24px] tracking-[-1.5px] font-semibold; }
            .brand span { @apply text-[#ff5a1f]; }
            .topbar nav { @apply flex items-center gap-6 text-sm; }
            .topbar nav > a { @apply relative py-2 transition-colors duration-200; }
            .topbar nav > a:not(.cart-link):not(.nav-register):after { content: ""; @apply absolute left-0 -bottom-1 h-0.5 w-0 rounded-full bg-[#ff5a1f] transition-all duration-200; }
            .topbar nav > a:not(.cart-link):not(.nav-register):hover:after { @apply w-full; }
            .topbar nav a:hover { @apply text-[#ff5a1f]; }
            .nav-register { @apply rounded-full border border-[#171719] px-4 py-2.5 transition-all duration-200; }
            .nav-register:hover { @apply bg-[#171719] text-white; }
            .cart-link { @apply rounded-full bg-[#171719] px-4 py-2.5 text-white transition-transform duration-200; }
            .cart-link:hover { @apply -translate-y-0.5 text-white; }
            .cart-link b { @apply inline-grid place-items-center min-w-[22px] h-[22px] rounded-full bg-[#ff5a1f] text-white ml-1 px-1 text-xs; }
            main { @apply min-h-[calc(100vh-150px)]; }
            .hero { @apply relative max-w-[1180px] min-h-[500px] mx-auto mt-6 px-[72px] py-[72px] grid grid-cols-[1.1fr_.9fr] items-center overflow-hidden rounded-[32px]; background: linear-gradient(135deg, #fff7ed 0%, #f5efe7 60%, #ece5da 100%); box-shadow: 0 24px 70px rgba(76,54,35,.10); }
            .hero:before { content: ""; @apply absolute w-[420px] h-[420px] rounded-full -right-20 -bottom-44 bg-[#ff5a1f]/10; }
            .hero > div:first-child { @apply relative z-10; }
            .eyebrow { @apply inline-flex text-[#ff5a1f] text-xs font-semibold tracking-[2.5px]; }
            .hero h1 { @apply text-[72px] leading-[1.02] my-[18px] mx-0 tracking-[-4px] font-normal; }
            .hero p { @apply max-w-[480px] text-[#77777f] mb-7 leading-7 text-lg; }
            .hero .button { @apply font-normal; }
            .hero-shoe { @apply relative z-10 text-[220px] text-center drop-shadow-2xl; transform: rotate(-12deg); transition: transform .35s cubic-bezier(.2,.8,.2,1); animation: floatShoes 4s ease-in-out infinite; }
            .button { @apply inline-flex min-h-[48px] items-center justify-center rounded-full border-0 bg-[#171719] text-white px-7 py-3 cursor-pointer font-medium text-center shadow-lg shadow-black/10 transition-all duration-200; }
            .button:hover { @apply -translate-y-0.5 bg-[#ff5a1f] shadow-xl shadow-[#ff5a1f]/20; }
            .section { @apply max-w-[1180px] mx-auto my-[88px] px-6; }
            .section-heading { @apply flex items-end justify-between mb-8; }
            .section-heading h2, .page-header h1 { @apply text-[42px] leading-tight mt-2 mb-0 tracking-[-2px]; }
            .section-heading > a { @apply rounded-full border border-[#e4e4e7] px-4 py-2 text-sm transition-all duration-200; }
            .section-heading > a:hover { @apply border-[#171719] bg-[#171719] text-white; }
            .category-grid { @apply grid grid-cols-4 gap-5; }
            .category-card { @apply min-h-[220px] rounded-3xl bg-[#f1ede7] flex flex-col justify-end p-6 transition-all duration-300; box-shadow: inset 0 0 0 1px rgba(23,23,25,.04); }
            .category-card:hover { @apply -translate-y-2 bg-[#ebe3d8]; box-shadow: 0 18px 40px rgba(23,23,25,.10); }
            .category-card span { @apply text-[68px] m-auto transition-transform duration-300; }
            .category-card:hover span { transform: scale(1.08) rotate(-5deg); }
            .category-card strong { @apply text-lg mt-4; }
            .category-card small { @apply text-[#77777f] mt-1; }
            .product-grid { @apply grid grid-cols-3 gap-7; }
            .product-card { @apply min-w-0 rounded-2xl bg-white p-3 transition-all duration-300; box-shadow: 0 10px 35px rgba(23,23,25,.06); }
            .product-card:hover { @apply -translate-y-2; box-shadow: 0 24px 50px rgba(23,23,25,.12); }
            .product-image { @apply h-[300px] rounded-xl grid place-items-center bg-gradient-to-br from-[#f8f5ef] to-[#eeeae3] overflow-hidden; }
            .product-image span { @apply text-[150px] transition-transform duration-300; }
            .product-card:hover .product-image span { transform: scale(1.08) rotate(-5deg); }
            .product-category { @apply block text-[#77777f] text-xs mt-4 px-1; }
            .product-card h3 { @apply my-[6px] mb-3 px-1 text-lg; }
            .product-bottom { @apply flex justify-between items-center px-1 pb-1; }
            .product-bottom button { @apply w-10 h-10 rounded-full border-0 bg-[#171719] text-white cursor-pointer text-xl transition-all duration-200; }
            .product-bottom button:hover { @apply bg-[#ff5a1f] rotate-90; }
            .page-header { @apply max-w-[1180px] mt-12 mb-8 mx-auto px-6; }
            .catalog-layout { @apply max-w-[1180px] mx-auto mb-20 px-6 grid grid-cols-[220px_1fr] gap-8; }
            .filters { @apply h-fit sticky top-24 rounded-2xl border border-[#ededed] bg-white p-5 shadow-lg shadow-black/[0.04]; }
            .filters h3 { @apply mt-0 mb-3 text-lg; }
            .filters a { @apply block rounded-lg px-3 py-2.5 text-[#77777f] transition-all duration-200; }
            .filters a.active, .filters a:hover { @apply bg-[#171719] text-white; }
            .detail-layout { @apply max-w-[1180px] mt-12 mb-20 mx-auto p-6 grid grid-cols-2 gap-16; }
            .detail-image { @apply h-[520px] rounded-[28px] grid place-items-center bg-gradient-to-br from-[#f8f5ef] to-[#ebe5da] text-[260px]; box-shadow: inset 0 0 0 1px rgba(23,23,25,.04); }
            .detail-info { @apply self-center; }
            .detail-info h1 { @apply text-[48px] my-3 tracking-[-2px]; }
            .detail-price { @apply block text-[30px] mb-5 text-[#ff5a1f]; }
            .detail-info p { @apply leading-8 text-[#77777f]; }
            .stock { @apply text-[#77777f]; }
            .add-cart { @apply flex items-end gap-3 mt-7; }
            .add-cart label, .auth-card label, .checkout-form label, .admin-form label { @apply flex flex-col gap-2 font-medium text-[13px]; }
            .add-cart input { @apply w-[82px]; }
            .auth-card { @apply max-w-[440px] my-16 mx-auto rounded-3xl border border-[#ededed] bg-white p-10 shadow-2xl shadow-black/[0.08]; }
            .auth-card h1 { @apply mt-2.5 mb-6 text-[36px]; }
            .auth-card form, .checkout-form { @apply flex flex-col gap-4; }
            .auth-card .button, .checkout-form .button { @apply w-full mt-2; }
            .auth-switch { @apply text-center text-[#77777f] mt-6; }
            .auth-switch a { @apply text-[#ff5a1f] font-medium; }
            .error, .success { @apply rounded-xl p-3 mb-4 border-l-4; border-left-color: #c0392b; background: #fff0ed; }
            .success { border-left-color: #27ae60; background: #edf8f1; }
            .cart-layout { @apply max-w-[1180px] mx-auto mb-20 px-6 grid grid-cols-[1fr_340px] gap-8; }
            .cart-items { @apply rounded-2xl bg-white px-6 border border-[#ededed]; }
            .cart-item { @apply grid grid-cols-[110px_1fr_auto_auto] gap-5 items-center border-b border-[#ededed] py-5; }
            .cart-thumb { @apply h-[110px] rounded-xl grid place-items-center bg-[#f5f1e9] text-[54px]; }
            .cart-name h3 { @apply mt-0 mb-2; }
            .quantity-form { @apply flex gap-2; }
            .quantity-form input { @apply w-16 px-2 text-center; }
            .quantity-form button { @apply rounded-lg border-0 bg-[#171719] text-white px-3 cursor-pointer; }
            .remove { @apply rounded-full px-3 py-2 text-[#bd3929] transition-colors duration-200; }
            .remove:hover { @apply bg-[#fff0ed]; }
            .summary { @apply sticky top-24 rounded-2xl bg-[#171719] text-white p-7 h-fit; box-shadow: 0 20px 45px rgba(23,23,25,.14); }
            .summary h3 { @apply text-xl mb-5; }
            .summary div { @apply flex justify-between my-4; }
            .summary hr { @apply border-0 border-t border-white/15; }
            .summary-total { @apply text-xl; }
            .summary .button { @apply w-full mt-3 bg-[#ff5a1f]; }
            .summary .button:hover { @apply bg-white text-[#171719]; }
            .empty-cart { @apply text-center py-20 px-5; }
            .empty-cart span { @apply text-[80px] block mb-4; }
            .checkout-layout { @apply max-w-[1180px] mx-auto mb-20 px-6 grid grid-cols-[1fr_340px] gap-8; }
            .checkout-form { @apply rounded-2xl bg-white border border-[#ededed] p-7; }
            .table-card { @apply max-w-[1180px] mx-auto mb-20 rounded-2xl p-6 border border-[#ededed] bg-white overflow-x-auto shadow-lg shadow-black/[0.04]; }
            .table-card table, .admin-content table { @apply w-full border-collapse; }
            .table-card tbody tr { @apply transition-colors duration-150; }
            .table-card tbody tr:hover { @apply bg-[#faf8f5]; }
            .status { @apply rounded-full bg-[#fff1e9] text-[#c54b1c] px-3 py-1.5 text-xs; }
            .order-detail { @apply max-w-[1180px] mx-auto mb-20 px-6 grid grid-cols-[1fr_340px] gap-8; }
            .order-detail .table-card { @apply m-0 w-full; }
            .admin-layout { @apply max-w-[1180px] mx-auto my-[40px] mb-20 grid grid-cols-[220px_1fr] min-h-[600px] gap-6 px-6; }
            .admin-nav { @apply sticky top-24 h-fit rounded-2xl bg-[#171719] text-white p-5 flex flex-col; }
            .admin-nav h2 { @apply text-lg mt-0 mb-5 px-3; }
            .admin-nav a { @apply rounded-lg text-[#aaa] px-3 py-3 my-0.5 transition-all duration-200; }
            .admin-nav a.active, .admin-nav a:hover { @apply text-white bg-[#ff5a1f]; }
            .admin-content { @apply px-0 pb-8 pt-0; }
            .admin-content .page-header { @apply my-6 mx-0 p-0; }
            .stat-grid { @apply grid grid-cols-4 gap-4 mb-6; }
            .stat-card { @apply rounded-2xl bg-white p-6 flex flex-col gap-2; border border-[#ededed]; box-shadow: 0 10px 30px rgba(23,23,25,.05); }
            .stat-card span { @apply text-[#77777f]; }
            .stat-card strong { @apply text-2xl text-[#ff5a1f]; }
            .admin-content .table-card { @apply w-full p-5 border border-[#ededed] m-0; }
            .admin-form { @apply grid grid-cols-3 gap-3 rounded-2xl bg-white border border-[#ededed] p-5 mb-6; }
            .admin-form .full { grid-column: 1 / -1; }
            .admin-form .button { @apply w-fit; }
            .status-form { @apply flex gap-2; }
            .status-form select { @apply min-w-[150px] px-2 py-2; }
            .status-form button { @apply rounded-lg border-0 bg-[#171719] text-white px-3 cursor-pointer; }
            footer { @apply max-w-[1180px] mx-auto min-h-[130px] px-6 py-8 border-t border-[#e4e4e7] flex justify-between items-end text-[#77777f]; }
            footer strong { @apply text-[#171719]; }
            .empty { @apply text-center text-[#77777f] col-span-full py-16; }
            .flash { @apply max-w-[1180px] mt-4 mx-auto px-4 py-3 rounded-xl border-l-4; border-left-color: #4f46e5; background: #eef2ff; }
            .flash.success { border-left-color: #27ae60; background: #edf8f1; }
            .flash.error { border-left-color: #c0392b; background: #fff0ed; }
            .flash.warning { border-left-color: #e4a11b; background: #fff8e6; }
            .filter-form { @apply flex flex-col gap-2 mb-5; }
            .filter-form input, .filter-form select { @apply w-full; }
            .filter-form .button { @apply mt-1; }
            .clear-filter { @apply text-[#77777f] text-xs text-center py-1; }
            .result-count { @apply col-span-full text-[#77777f] m-0; }
            .pagination { @apply col-span-full flex gap-2 mt-6; }
            .pagination a { @apply w-[38px] h-[38px] rounded-full grid place-items-center border border-[#e4e4e7] bg-white transition-all duration-200; }
            .pagination a.active, .pagination a:hover { @apply bg-[#171719] text-white border-[#171719]; }
            .not-found { @apply min-h-[520px] flex flex-col items-center justify-center text-center; }
            .not-found > span { @apply text-[#ff5a1f] text-[120px] font-semibold leading-none; }
            .not-found h1 { @apply mt-3 mb-1; }
            .not-found p { @apply text-[#77777f] mb-6; }
            .category-form { @apply grid-cols-[1fr_auto] items-end; }
            @keyframes floatShoes { 0%,100% { transform: translateY(0) rotate(-12deg); } 50% { transform: translateY(-14px) rotate(-8deg); } }
            @media (prefers-reduced-motion: reduce) { * { scroll-behavior: auto !important; animation-duration: .01ms !important; transition-duration: .01ms !important; } }
            @media (max-width: 800px) {
                .topbar { @apply h-auto py-4 items-start px-4; }
                .topbar nav { @apply gap-2 flex-wrap justify-end max-w-[70%]; }
                .hero { @apply grid-cols-1 px-6 py-12 rounded-2xl; }
                .hero h1 { @apply text-[48px]; }
                .hero-shoe { @apply text-[140px] mt-6; }
                .category-grid, .product-grid { @apply grid-cols-2 gap-3; }
                .category-card { @apply min-h-[170px]; }
                .product-image { @apply h-[220px]; }
                .product-image span { @apply text-[100px]; }
                .catalog-layout, .detail-layout, .cart-layout, .checkout-layout, .order-detail, .admin-layout { @apply grid-cols-1; }
                .filters { @apply static; }
                .detail-image { @apply h-[340px] text-[180px]; }
                .admin-nav { @apply static grid grid-cols-3 h-auto; }
                .admin-nav h2 { grid-column: 1 / -1; }
                .stat-grid { @apply grid-cols-2; }
                .admin-form { @apply grid-cols-1; }
                .cart-items { @apply px-4; }
                .cart-item { @apply grid-cols-[80px_1fr]; }
                .cart-thumb { @apply h-20; }
                .quantity-form, .cart-item .remove { @apply col-span-1; }
                .summary { @apply static; }
                .section-heading h2, .page-header h1 { @apply text-[34px]; }
            }
        }
    </style>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="?r=home"><span>SHOE</span>SHOP</a>
    <nav>
        <a href="?r=home">หน้าแรก</a>
        <a href="?r=products">สินค้าทั้งหมด</a>
        <?php if (isset($_SESSION['user'])): ?>
            <?php if (isAdmin()): ?><a href="?r=admin">หลังบ้าน</a><?php endif; ?>
            <a href="?r=orders">คำสั่งซื้อ</a>
            <a href="?r=profile">โปรไฟล์</a>
            <a href="?r=logout">ออกจากระบบ</a>
        <?php else: ?>
            <a href="?r=login">เข้าสู่ระบบ</a>
            <a class="nav-register" href="?r=register">สมัครสมาชิก</a>
        <?php endif; ?>
        <a class="cart-link" href="?r=cart">ตะกร้า <b><?= cartCount() ?></b></a>
    </nav>
</header>
<main>
<?php if (!empty($_SESSION['flash'])): ?>
    <div class="flash <?= htmlspecialchars($_SESSION['flash']['type']) ?>">
        <?= htmlspecialchars($_SESSION['flash']['message']) ?>
    </div>
<?php unset($_SESSION['flash']); endif; ?>
