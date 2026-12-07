<?php
require_once __DIR__ . "/includes/config.php";
$isCustomerLoggedIn = !empty($_SESSION['uid']) && (($_SESSION['role'] ?? '') === 'customer');
$checkoutCustomerName = '';
$checkoutCustomerEmail = '';
if ($isCustomerLoggedIn) {
    try {
        $customerStmt = db()->prepare("SELECT username, email FROM users WHERE id = ? AND role = 'customer' AND is_active = 1 LIMIT 1");
        $customerStmt->execute([$_SESSION['uid']]);
        $checkoutCustomer = $customerStmt->fetch() ?: [];
        $checkoutCustomerName = $checkoutCustomer['username'] ?? ($_SESSION['name'] ?? '');
        $checkoutCustomerEmail = $checkoutCustomer['email'] ?? '';
    } catch (Throwable $e) {
        error_log('Unable to load checkout customer: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Our Products</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600&family=Poppins:wght@300;400;500&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./headerfooter/header.css">
    <link rel="stylesheet" href="./headerfooter/footer.css">

     <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>

    <?php include './headerfooter/header.php'; ?>

    <main class="wrap" id="app" data-csrf="<?php echo e(csrf()); ?>" data-customer-logged-in="<?php echo $isCustomerLoggedIn ? '1' : '0'; ?>" data-customer-name="<?php echo e($checkoutCustomerName); ?>" data-customer-email="<?php echo e($checkoutCustomerEmail); ?>"></main>
    <a class="fab" href="#cart" id="floating-cart" aria-label="View cart" aria-controls="cart-drawer" aria-expanded="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M3 4h2l2.4 11h10.2L20 7H6" />
            <circle cx="9" cy="19" r="1.4" />
            <circle cx="17" cy="19" r="1.4" />
        </svg>
        CART <span class="badge" id="count">0</span>
    </a>
    <div class="toast" id="toast"></div>
    <div class="cart-drawer-backdrop" id="cart-backdrop" hidden></div>
    <aside class="cart-drawer" id="cart-drawer" aria-label="Shopping cart" aria-hidden="true">
        <div class="cart-drawer-head"><h2>Your Cart</h2><button type="button" id="close-cart" aria-label="Close cart">&times;</button></div>
        <div id="cart-drawer-content"></div>
    </aside>

    <script>
        /* ============================================================
           PRODUCT IMAGE LINKS
           Replace each 'PASTE-LINK-HERE' with your direct image link
           (ending in .jpg / .png / .webp). Keep the quotes and commas.
           If a link is empty or broken, a bottle illustration shows instead.
           ============================================================ */
        const IMG = [
            /* 1  Premium Hair Styling Wax  */
            'https://morfose.eu/wp-content/uploads/2023/11/Ossion-Premium-Barber-Line-Extra-Hold-Sac-Wax-150-ML-min.jpg',
            /* 2  Professional Hair Gel     */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQGmhm79e572m43CQyGRsZ3j3Jhgb2xhaCrxzExSBsV4RIOgFsaMgjlno4&s=10',
            /* 3  Men's Fortifying Shampoo  */
            'https://dhamart.pk/storage/dove-mencare-fresh-clean-2in1-fortifying-shampoo-conditioner-250ml.webp',
            /* 4  Beard Growth Oil          */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTsaU0ySLI6KDKhc-IxPwQN5cKEH3O1Bwx0lI-hQcm8Z7lsBF8dpR9uzcM&s=10',
            /* 5  Men's Charcoal Face Wash  */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRl-4ivxLGHV6klL3cInz1yXfdk8oPgN4X6YDsCGZdJUy5A744RJyHDpH4&s=10',
            /* 6  Daily Hair Conditioner    */
            'https://cloudinary.images-iherb.com/image/upload/f_auto,q_auto:eco/images/dve/dve86670/l/16.jpg',
            /* 7  Beard Softening Cream     */
            'https://m.media-amazon.com/images/I/61UQGhHCvRL.jpg',
            /* 8  Men's Shine Hair Serum    */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRm9cBwJbyhnN7IByuIqrXKHQEuCm5piTrZ0jX-XPdJp2FxoBuZibauHYY&s=10',
            /* 9  Keratin Hair Mask         */
            'https://bioaqua.com.pk/cdn/shop/products/6b939606e20d6d8479793ac4c3341749_1200x.jpg?v=1655284207',
            /* 10 Hair Repair Shampoo       */
            'https://www.myvitaminstore.pk/cdn/shop/files/hair-repair-shampoo-250ml-conatural-803000.jpg?v=1713779354',
            /* 11 Premium Hair Conditioner  */
            'https://cosmocosmetics.pk/cdn/shop/files/avocado-condinore-1000ml_1.jpg?v=1778737381',
            /* 12 Silk Shine Hair Serum     */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS8XklDylH-rUhBl9kXIELHayOOw5hDWOYpNaiGDYLZdw&s=10',
            /* 13 Radiance Facial Cleanser  */
            'https://signatureprofessional.pk/cdn/shop/files/raidiance_boosting_face_wash.jpg?v=1756894662',
            /* 14 Rose Skin Moisturizer     */
            'https://bioaqua.com.pk/cdn/shop/files/Bioaqua_Rose_Hyaluronic_Acid_Moisturizing_Anti_Aging_Face_Lotion_100ml_1200x.jpg?v=1724887530',
            /* 15 Hair Straightening Cream  */
            'https://beautifly.pk/cdn/shop/files/Schwarzkopf_Blow_Dry_Straightening_Cream_150_ml.webp?v=1785769338',
            /* 16 Professional Hair Oil     */
            'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSBWKK858z-odu0cWYDfms6lBfAO5mH3FyHt1hcafT-vLdH007DeOSydig&s=10'
        ];

        const P = [
            // [id,cat,name,short,long,price,rating,shape,bodyColor,labelColor]  (shape/colors = fallback illustration only)
            [1, 'men', 'Premium Hair Styling Wax', 'Strong hold with a matte finish.', 'A professional-grade styling wax with a strong, flexible hold and natural matte finish. Enriched with beeswax and shea butter, it shapes, textures and lasts all day without flaking.', 1850, 4.5, 'jar', '#232524', '#facac8'],
            [2, 'men', 'Professional Hair Gel', 'Sharp definition, all-day control.', 'Salon-formulated gel delivering a firm, high-shine hold. Alcohol-free and quick drying, it keeps every strand in place without stiffness.', 1250, 4.0, 'tube', '#c5968e', '#f8dcdb'],
            [3, 'men', 'Men’s Fortifying Shampoo', 'Deep clean for strong, healthy hair.', 'A refreshing daily shampoo that removes build-up and strengthens the hair from root to tip, leaving the scalp balanced and the hair full of body.', 1450, 4.5, 'bottle', '#232524', '#c5968e'],
            [4, 'men', 'Beard Growth Oil', 'Nourishes and encourages fuller beards.', 'A light blend of argan, jojoba and castor oils that moisturises skin beneath the beard, reduces itch and supports thicker, healthier growth.', 2200, 5, 'dropper', '#c5968e', '#232524'],
            [5, 'men', 'Men’s Charcoal Face Wash', 'Purifying cleanse for fresh skin.', 'Activated charcoal gel wash that lifts oil, dirt and impurities while keeping skin soft and comfortable. Suitable for daily use.', 1100, 4.0, 'tube', '#232524', '#f8dcdb'],
            [6, 'men', 'Daily Hair Conditioner', 'Softens and smooths every wash.', 'A lightweight conditioner that detangles, hydrates and adds manageable softness without weighing hair down.', 1500, 4.0, 'bottle', '#facac8', '#232524'],
            [7, 'men', 'Beard Softening Cream', 'Soft, tamed, comfortable beard.', 'A rich leave-in cream with shea butter and vitamin E that softens coarse beard hair, tames flyaways and keeps skin moisturised.', 1750, 4.5, 'jar', '#c5968e', '#ffffff'],
            [8, 'men', 'Men’s Shine Hair Serum', 'Frizz control with a polished look.', 'A silky, non-greasy serum that smooths frizz, protects from heat and adds a healthy natural shine.', 1950, 4.0, 'pump', '#232524', '#facac8'],
            [9, 'women', 'Keratin Hair Mask', 'Intensive repair for damaged hair.', 'A deeply restorative keratin mask that rebuilds strength, restores elasticity and leaves hair silky, glossy and visibly smoother after one use.', 3200, 5, 'jar', '#facac8', '#232524'],
            [10, 'women', 'Hair Repair Shampoo', 'Gentle cleansing with repair care.', 'Sulfate-free shampoo infused with keratin and argan oil to repair split ends, cleanse gently and protect colour-treated hair.', 2100, 4.5, 'bottle', '#c5968e', '#ffffff'],
            [11, 'women', 'Premium Hair Conditioner', 'Luxurious softness and moisture.', 'A creamy, hydrating conditioner with almond oil that detangles instantly and leaves hair soft, bouncy and shiny.', 2300, 4.5, 'bottle', '#ffffff', '#c5968e'],
            [12, 'women', 'Silk Shine Hair Serum', 'Silky, glossy, frizz-free finish.', 'A weightless serum with silk proteins and vitamin E that tames frizz, seals ends and gives mirror-like shine.', 2450, 4.5, 'dropper', '#facac8', '#232524'],
            [13, 'women', 'Radiance Facial Cleanser', 'Fresh, clear, glowing skin.', 'A gentle cream cleanser with rose extract that removes makeup and impurities while keeping skin soft and balanced.', 1900, 4.0, 'pump', '#f8dcdb', '#c5968e'],
            [14, 'women', 'Rose Skin Moisturizer', '24-hour hydration with a soft glow.', 'A velvety moisturiser with hyaluronic acid and rose oil that locks in moisture and leaves skin supple and radiant.', 2650, 5, 'jar', '#c5968e', '#f8dcdb'],
            [15, 'women', 'Hair Straightening Cream', 'Smooth, sleek, straight styling.', 'A heat-activated smoothing cream that relaxes frizz and waves, giving long-lasting sleek, straight hair with brilliant shine.', 2800, 4.0, 'tube', '#232524', '#facac8'],
            [16, 'women', 'Professional Hair Oil', 'Nourishing oil for lustrous hair.', 'A luxurious blend of argan, coconut and camellia oils that deeply nourishes, adds shine and repairs dry, brittle hair.', 2350, 4.5, 'dropper', '#232524', '#c5968e']
        ].map(a => ({
            id: a[0],
            cat: a[1],
            name: a[2],
            short: a[3],
            long: a[4],
            price: a[5],
            rating: a[6],
            shape: a[7],
            c: a[8],
            l: a[9],
            img: IMG[a[0] - 1]
        }));

        const rs = n => 'Rs. ' + n.toLocaleString('en-PK');

        /* Fallback illustration (shown only if the image link is missing or broken) */
        function art(p) {
            const {
                c,
                l,
                shape
            } = p, stroke = '#232524', txt = l === '#232524' ? '#f8dcdb' : '#232524';
            const label = (x, y, w, h) => `<rect x="${x}" y="${y}" width="${w}" height="${h}" rx="6" fill="${l}"/><text x="${x + w / 2}" y="${y + h / 2 - 2}" font-family="Georgia,serif" font-size="11" letter-spacing="2" text-anchor="middle" fill="${txt}">SALON</text><text x="${x + w / 2}" y="${y + h / 2 + 14}" font-family="Georgia,serif" font-size="8" text-anchor="middle" fill="${txt}">${p.cat === 'men' ? 'HOMME' : 'FEMME'}</text>`;
            let s = '';
            if (shape === 'bottle') s = `<rect x="80" y="40" width="40" height="22" rx="4" fill="${stroke}"/><rect x="55" y="62" width="90" height="140" rx="22" fill="${c}" stroke="${stroke}" stroke-width="2"/>${label(66, 100, 68, 62)}`;
            if (shape === 'jar') s = `<rect x="45" y="85" width="110" height="26" rx="8" fill="${stroke}"/><rect x="50" y="111" width="100" height="80" rx="14" fill="${c}" stroke="${stroke}" stroke-width="2"/>${label(62, 128, 76, 50)}`;
            if (shape === 'tube') s = `<path d="M62 62h76l-8 130H70z" fill="${c}" stroke="${stroke}" stroke-width="2"/><rect x="62" y="48" width="76" height="16" rx="3" fill="${stroke}"/><rect x="75" y="188" width="50" height="12" rx="2" fill="${stroke}"/>${label(72, 100, 56, 56)}`;
            if (shape === 'dropper') s = `<ellipse cx="100" cy="38" rx="14" ry="22" fill="${stroke}"/><rect x="82" y="56" width="36" height="16" rx="3" fill="${l}" stroke="${stroke}" stroke-width="2"/><rect x="58" y="72" width="84" height="124" rx="16" fill="${c}" stroke="${stroke}" stroke-width="2"/>${label(68, 106, 64, 58)}`;
            if (shape === 'pump') s = `<path d="M92 30h40v12h-26v14h-14z" fill="${stroke}"/><rect x="90" y="52" width="20" height="14" fill="${stroke}"/><rect x="58" y="66" width="84" height="132" rx="14" fill="${c}" stroke="${stroke}" stroke-width="2"/>${label(68, 102, 64, 60)}`;
            return `<svg viewBox="0 0 200 240" role="img" aria-label="${p.name}"><ellipse cx="100" cy="208" rx="62" ry="8" fill="#232524" opacity=".12"/><circle cx="100" cy="120" r="92" fill="#fff" opacity=".35"/>${s}</svg>`;
        }
        /* Product photo from your link, with illustration fallback */
        const pic = p => (!p.img || p.img === 'PASTE-LINK-HERE') ? art(p) : `<img src="${p.img}" alt="${p.name}" loading="lazy" onerror="fb(this,${p.id})">`;

        function fb(el, id) {
            const p = P.find(x => x.id === id);
            el.parentNode.innerHTML = art(p)
        }
        const stars = r => `<span class="stars">★★★★★<i style="width:${r / 5 * 100}%">★★★★★</i></span>`;

        // Cart data is stored in the browser, so validate it before using it.
        const MAX = 10;
        let cart = [];
        try {
            const stored = JSON.parse(localStorage.getItem('salon-cart') || '[]');
            if (Array.isArray(stored)) {
                const quantities = new Map();
                stored.forEach(item => {
                    const id = Number(item?.id);
                    const qty = Number(item?.q);
                    if (P.some(product => product.id === id) && Number.isInteger(qty) && qty > 0) {
                        quantities.set(id, Math.min(MAX, (quantities.get(id) || 0) + qty));
                    }
                });
                cart = Array.from(quantities, ([id, q]) => ({ id, q }));
            }
        } catch (e) {
            cart = [];
        }
        const save = () => {
            try {
                localStorage.setItem('salon-cart', JSON.stringify(cart))
            } catch (e) {}
            document.getElementById('count').textContent = cart.reduce((a, i) => a + i.q, 0);
            const headerCount = document.querySelector('.salon-hdr-cart-count');
            if (headerCount) headerCount.textContent = cart.reduce((a, i) => a + i.q, 0);
            if (document.getElementById('cart-drawer')?.classList.contains('open')) renderDrawer();
        };
        function add(id, q) {
            if (!P.some(product => product.id === id)) return;
            q = Math.max(1, Math.min(MAX, parseInt(q) || 1));
            const it = cart.find(i => i.id === id);
            if (it) it.q = Math.min(MAX, it.q + q);
            else cart.push({
                id,
                q
            });
            save();
            toast(`${P.find(p => p.id === id).name} added to cart ✓`);
        }

        function chg(id, d) {
            const it = cart.find(i => i.id === id);
            if (!it) return;
            it.q = Math.max(1, Math.min(MAX, it.q + d));
            save();
            cartView()
        }

        function rm(id) {
            cart = cart.filter(i => i.id !== id);
            save();
            cartView()
        }
        let tt;

        function toast(m) {
            const t = document.getElementById('toast');
            t.textContent = m;
            t.classList.add('show');
            clearTimeout(tt);
            tt = setTimeout(() => t.classList.remove('show'), 2200)
        }

        // views
        const app = document.getElementById('app');
        const show = h => {
            app.innerHTML = h;
            window.scrollTo(0, 0)
        };
        let filter = 'all';

        function listView() {
            show(`<h1 class="title">Our Products</h1>
 <div class="filters">${['all', 'men', 'women'].map(f => `<button data-f="${f}" class="${f === filter ? 'on' : ''}">${f === 'all' ? 'ALL' : f.toUpperCase() + 'S'}</button>`).join('')}</div>
 <div class="grid">${P.map((p, i) => `<article class="card" data-cat="${p.cat}">
 <div class="img">${pic(p)}</div><div class="info"><h3>${p.name}</h3><p>${p.short}</p>
 <div class="stars-row">${stars(p.rating)}<span>${p.rating.toFixed(1)}</span></div><div class="price">${rs(p.price)}</div>
 <a class="btn" href="products.php?product=${p.id}">View Product</a></div></article>`).join('')}</div>`);
            const apply = () => {
                document.querySelectorAll('.filters button').forEach(b => b.classList.toggle('on', b.dataset.f === filter));
                document.querySelectorAll('.card').forEach((c, i) => {
                    const ok = filter === 'all' || c.dataset.cat === filter;
                    c.classList.toggle('hide', !ok);
                    if (ok) {
                        c.style.animation = 'none';
                        c.offsetHeight;
                        c.style.animation = `in .45s ease ${i % 8 * 40}ms both`
                    }
                })
            };
            document.querySelectorAll('.filters button').forEach(b => b.onclick = () => {
                filter = b.dataset.f;
                apply()
            });
            apply();
        }

        function detailView(id) {
            const p = P.find(x => x.id === id);
            if (!p) return listView();
            let q = 1;
            show(`<a class="btn ghost back" href="#products">← Back to Products</a>
 <section class="detail"><div class="img">${pic(p)}</div><div class="txt">
 <span class="cat">${p.cat === 'men' ? 'Men’s' : 'Women’s'} Collection</span><h2>${p.name}</h2>
 <div class="stars-row">${stars(p.rating)}<span>${p.rating.toFixed(1)} / 5</span></div>
 <div class="big">${rs(p.price)}</div><p class="desc">${p.long}</p>
 <div class="row"><div class="qty"><button id="m" aria-label="Decrease">−</button><span id="q">1</span><button id="pl" aria-label="Increase">+</button></div>
 <button class="btn" id="add">Add to Cart</button></div></div></section>`);
            const set = v => {
                q = Math.max(1, Math.min(MAX, v));
                document.getElementById('q').textContent = q
            };
            document.getElementById('m').onclick = () => set(q - 1);
            document.getElementById('pl').onclick = () => set(q + 1);
            document.getElementById('add').onclick = () => {
                add(p.id, q);
                set(1)
            };
        }

        function cartView() {
            const keep = window.scrollY;
            if (!cart.length) {
                show(`<a class="btn ghost back" href="#products">← Back to Products</a><h1 class="title">Your Cart</h1><div class="empty" style="margin-top:40px"><svg viewBox="0 0 24 24" fill="none" stroke="#c5968e" stroke-width="1.5"><path d="M3 4h2l2.4 11h10.2L20 7H6"/><circle cx="9" cy="19" r="1.4"/><circle cx="17" cy="19" r="1.4"/></svg><h2>Your cart is empty</h2><p class="desc">Discover our luxury salon essentials and treat yourself.</p><a class="btn" href="#products">Shop Products</a></div>`);
                return
            }
            let total = 0;
            const rows = cart.map(i => {
                const p = P.find(x => x.id === i.id);
                if (!p) return '';
                const sub = p.price * i.q;
                total += sub;
                return `<div class="item"><div class="img">${pic(p)}</div><div><h3>${p.name}</h3><span class="desc">${rs(p.price)} each</span></div>
 <div class="qty"><button onclick="chg(${p.id},-1)" aria-label="Decrease">−</button><span>${i.q}</span><button onclick="chg(${p.id},1)" aria-label="Increase">+</button></div>
 <strong>${rs(sub)}</strong><button class="rm" onclick="rm(${p.id})">Remove</button></div>`
            }).join('');
            show(`<a class="btn ghost back" href="#products">← Back to Products</a><h1 class="title">Your Cart</h1><div class="items" style="margin-top:36px">${rows}</div>
 <div class="sum"><div><span>Subtotal</span><span>${rs(total)}</span></div><div class="tot"><span>Total</span><span>${rs(total)}</span></div>
 <a class="btn" href="#checkout">Checkout</a><a class="btn ghost" href="#products">Continue Shopping</a></div>`);
            window.scrollTo(0, keep);
        }

        function checkoutView() {
            if (!cart.length) { cartView(); return; }
            if (app.dataset.customerLoggedIn !== '1') {
                const loginUrl = 'auth/login.php?next=checkout';
                const registerUrl = 'auth/register.php?next=checkout';
                show(`<a class="btn ghost back" href="#cart">← Back to Cart</a>
                  <section class="checkout-login-required">
                    <h1 class="title">Login Required</h1>
                    <p class="desc">Please log in to your customer account before placing an order. Your cart will be saved while you sign in or create an account.</p>
                    <div class="checkout-auth-actions">
                      <a class="btn" href="${loginUrl}">Login to Continue</a>
                      <a class="btn ghost" href="${registerUrl}">Create Account</a>
                    </div>
                  </section>`);
                return;
            }
            const total = cart.reduce((sum, item) => {
                const p = P.find(x => x.id === item.id);
                return sum + (p ? p.price * item.q : 0);
            }, 0);
            show(`<a class="btn ghost back" href="#cart">← Back to Cart</a>
              <h1 class="title">Checkout</h1>
              <p class="desc">You are ordering as a signed-in customer.</p>
              <form class="checkout-form" action="place_order.php" method="post">
                <input type="hidden" name="csrf" value="${app.dataset.csrf}">
                <input type="hidden" name="cart" value='${JSON.stringify(cart)}'>
                <label>Full name<input name="name" value="${escapeAttr(app.dataset.customerName || '')}" required maxlength="100" autocomplete="name"></label>
                <label>Email address<input type="email" name="email" value="${escapeAttr(app.dataset.customerEmail || '')}" required maxlength="120" autocomplete="email"></label>
                <label>Phone number<input name="phone" required maxlength="30" autocomplete="tel"></label>
                <label>Delivery address<textarea name="address" required maxlength="1000" rows="3" autocomplete="street-address"></textarea></label>
                <div class="checkout-total"><span>Order total</span><strong>${rs(total)}</strong></div>
                <p class="desc">Payment method: Cash on Delivery</p>
                <button class="btn" type="submit">Place Order</button>
              </form>`);
        }

        function escapeAttr(value) {
            return String(value).replace(/[&<>"']/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
        }

        function orderSuccessView(id) {
            show(`<div class="empty order-success"><h1>Thank you for your order!</h1>
              <p>Your order <strong>#${id}</strong> has been received. We will contact you to confirm delivery.</p>
              <a class="btn" href="#products">Continue Shopping</a></div>`);
            cart = [];
            save();
        }

        const drawer = document.getElementById('cart-drawer');
        const drawerContent = document.getElementById('cart-drawer-content');
        const backdrop = document.getElementById('cart-backdrop');
        const fab = document.getElementById('floating-cart');

        function renderDrawer() {
            if (!cart.length) {
                drawerContent.innerHTML = `<div class="drawer-empty"><p>Your cart is empty.</p><a class="btn ghost" href="#products" id="drawer-continue-empty">Continue Shopping</a></div>`;
                return;
            }
            let total = 0;
            const rows = cart.map(item => {
                const product = P.find(x => x.id === item.id);
                if (!product) return '';
                const subtotal = product.price * item.q;
                total += subtotal;
                return `<div class="drawer-item"><div class="drawer-thumb">${pic(product)}</div><div class="drawer-product"><strong>${product.name}</strong><span>${rs(product.price)} × ${item.q}</span><div class="drawer-qty"><button type="button" data-drawer-change="-1" data-id="${product.id}">−</button><span>${item.q}</span><button type="button" data-drawer-change="1" data-id="${product.id}">+</button></div></div><strong>${rs(subtotal)}</strong><button type="button" class="drawer-remove" data-drawer-remove="${product.id}">Remove</button></div>`;
            }).join('');
            drawerContent.innerHTML = `<div class="drawer-items">${rows}</div><div class="drawer-total"><span>Total</span><strong>${rs(total)}</strong></div><div class="drawer-actions"><a class="btn" href="#checkout">Checkout</a><a class="btn ghost" href="#products" id="drawer-continue">Continue Shopping</a><a class="drawer-view-cart" href="#cart">View Full Cart</a></div>`;
        }
        function openDrawer() {
            renderDrawer();
            drawer.classList.add('open'); backdrop.hidden = false;
            drawer.setAttribute('aria-hidden', 'false'); fab.setAttribute('aria-expanded', 'true');
            document.body.classList.add('cart-drawer-open');
        }
        function closeDrawer() {
            drawer.classList.remove('open'); backdrop.hidden = true;
            drawer.setAttribute('aria-hidden', 'true'); fab.setAttribute('aria-expanded', 'false');
            document.body.classList.remove('cart-drawer-open');
        }
        document.getElementById('close-cart').addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', closeDrawer);
        fab.addEventListener('click', event => { event.preventDefault(); openDrawer(); });
        drawerContent.addEventListener('click', event => {
            const change = event.target.closest('[data-drawer-change]');
            const remove = event.target.closest('[data-drawer-remove]');
            if (change) { chg(Number(change.dataset.id), Number(change.dataset.drawerChange)); renderDrawer(); }
            if (remove) { rm(Number(remove.dataset.drawerRemove)); renderDrawer(); }
            if (event.target.closest('a')) closeDrawer();
        });
        function route() {
            const h = location.hash.slice(1);
            const productId = Number(new URLSearchParams(location.search).get('product'));
            if (h === 'cart') cartView();
            else if (h === 'checkout') checkoutView();
            else if (h.startsWith('product-')) detailView(parseInt(h.slice(8)));
            else if (h.startsWith('order-success-')) orderSuccessView(parseInt(h.slice(14)));
            else if (productId) detailView(productId);
            else listView();
            if (h === 'cart' || h === 'checkout') closeDrawer();
        }
        addEventListener('hashchange', route);
        save();
        route();
    </script>
    <?php include './headerfooter/footer.php'; ?>
</body>

</html>