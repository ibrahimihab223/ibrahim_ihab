const I = {
    cart: '<svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l2.5 12h11L21 7H6"/></svg>',
    user: '<svg viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="10" r="3"/><path d="M6 19c1-3 4-4 6-4s5 1 6 4"/></svg>',
    s: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#00000066" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>'
};

const P = {
    tape: ['T-shirt with Tape Details', 4.5, 120],
    jeans: ['Skinny Fit Jeans', 3.5, 240, 260, 20],
    check: ['Checkered Shirt', 4.5, 180],
    sleeve: ['Sleeve Striped T-shirt', 4.5, 130, 160, 30],
    vert: ['Vertical Striped Shirt', 5.0, 212, 232, 20],
    courage: ['Courage Graphic T-shirt', 4.0, 145],
    bermuda: ['Loose Fit Bermuda Shorts', 3.0, 80],
    faded: ['Faded Skinny Jeans', 4.5, 210],
    grad: ['Gradient Graphic T-shirt', 3.5, 145],
    polo: ['Polo with Tipping Details', 4.5, 180],
    bstripe: ['Black Striped T-shirt', 5.0, 120, 160, 30],
    contrast: ['Polo with Contrast Trims', 4.0, 212, 242, 20]
};

const IMG = {
    tape: '52ce3b469d8d7ff6e33f95a574450e07218fc909.png',
    jeans: '769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png',
    check: '15e68c103095df99e905b164718348af952a0f64.png',
    sleeve: '21d6bcec533545a2b1e10e90b8059bc1bc97eab5.png',
    vert: '51c45a78b417beff6f8fa6310534f3755fd23c5a.png',
    courage: '52ce3b469d8d7ff6e33f95a574450e07218fc909.png',
    bermuda: '89515d714a66d9ca1401101dee4cc689f8bb5ad2.png',
    faded: '769b9d60ff941dde9bc0e54431b8d8fe3182f5e9.png',
    grad: '21d6bcec533545a2b1e10e90b8059bc1bc97eab5.png',
    polo: '15e68c103095df99e905b164718348af952a0f64.png',
    bstripe: '51c45a78b417beff6f8fa6310534f3755fd23c5a.png',
    contrast: '52ce3b469d8d7ff6e33f95a574450e07218fc909.png'
};

const htmlEscapes = {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'};
const escapeHtml = value => String(value).replace(/[&<>"']/g, character => htmlEscapes[character]);
const st = n => '★'.repeat(Math.floor(n)) + (n % 1 ? '★' : '') + '<span style="color:#ddd">' + '★'.repeat(5 - Math.ceil(n)) + '</span>';
const card = k => {
    const [n, r, p, o, d] = P[k];
    return `<a class="card" href="product.php?sku=${encodeURIComponent(k)}"><div class="thumb"><img src="images/${IMG[k]}" alt="${n}"></div><h3>${n}</h3><div class="row"><span class="stars">${st(r)}</span><span class="rate"><b>${r.toFixed(1)}</b>/5</span></div><div class="price">$${p}${o ? `<s>$${o}</s><span class="off">-${d}%</span>` : ''}</div></a>`;
};
const grid = (id, ks) => {
    const element = document.getElementById(id);
    if (element) element.innerHTML = ks.map(card).join('');
};

const headerMount = document.querySelector('[data-header]');
if (headerMount) {
    headerMount.outerHTML = `<div class="topbar">Sign up and get 20% off to your first order. <a href="register.php">Sign Up Now</a><button class="x" aria-label="close" onclick="this.parentNode.remove()">✕</button></div>
<div class="wrap"><header class="header"><button class="menu-button" aria-label="Open menu" aria-expanded="false" onclick="const n=this.closest('.header').querySelector('.nav');n.classList.toggle('open');this.setAttribute('aria-expanded',n.classList.contains('open'))">☰</button><a class="logo" href="index.html">SHOP.CO</a><nav class="nav"><a href="category.php">Shop ⌄</a><a href="category.php">On Sale</a><a href="category.php">New Arrivals</a><a href="#">Brands</a></nav><label class="search">${I.s}<input id="productSearch" placeholder="Search for products..."></label><div class="icons"><a href="cart.php" aria-label="Cart">${I.cart}</a><a id="accountLink" href="login.php" aria-label="Account">${I.user}</a></div></header></div>`;

    fetch('api/auth.php?action=me')
        .then(response => response.ok ? response.json() : {user: null})
        .then(data => {
            const account = document.getElementById('accountLink');
            if (account && data.user) account.setAttribute('href', '#');
            if (data.user && data.user.is_admin) {
                const nav = document.querySelector('.nav');
                if (nav) nav.insertAdjacentHTML('beforeend', '<a href="admin-products.php">Add Products</a>');
            }
        })
        .catch(() => {});
}

const footerMount = document.querySelector('[data-footer]');
if (footerMount) {
    const newsletter = `<div class="wrap"><div class="news"><h2>Stay up to date about our latest offers</h2><form onsubmit="return false"><label class="f">✉<input placeholder="Enter your email address"></label><button class="btn w">Subscribe to Newsletter</button></form></div></div>`;
    footerMount.outerHTML = `<div style="position:relative;z-index:2;margin-top:80px">${newsletter}</div><div class="foot"><div class="wrap"><div class="fcols"><div><a class="logo" href="index.html">SHOP.CO</a><p>We have clothes that suits your style and which you’re proud to wear.</p></div><div><h5>COMPANY</h5><ul><li>About</li><li>Features</li><li>Works</li><li>Career</li></ul></div><div><h5>HELP</h5><ul><li>Customer Support</li><li>Delivery Details</li><li>Terms &amp; Conditions</li><li>Privacy Policy</li></ul></div></div><div class="copy"><span>Shop.co © 2000-2026, All Rights Reserved</span></div></div></div>`;
}

const search = document.getElementById('productSearch');
if (search) search.addEventListener('keydown', event => {
    if (event.key === 'Enter') {
        event.preventDefault();
        window.location.href = 'category.php';
    }
});

document.querySelectorAll('.news form').forEach(form => form.addEventListener('submit', event => {
    event.preventDefault();
    const input = form.querySelector('input');
    if (input.value.trim()) form.querySelector('button').textContent = 'Subscribed!';
}));

grid('na', ['tape', 'jeans', 'check', 'sleeve']);
grid('ts', ['vert', 'courage', 'bermuda', 'faded']);
grid('al', ['contrast', 'grad', 'polo', 'bstripe']);

document.querySelectorAll('.sizes span').forEach(size => size.addEventListener('click', function () {
    this.parentElement.querySelectorAll('.sel').forEach(item => item.classList.remove('sel'));
    this.classList.add('sel');
}));

const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async event => {
        event.preventDefault();
        const error = document.getElementById('authError');
        error.textContent = '';
        const response = await fetch('api/auth.php?action=login', {method: 'POST', body: new FormData(loginForm)});
        const data = await response.json();
        if (!response.ok) {
            error.textContent = data.error || 'Login failed.';
            return;
        }
        window.location.replace(loginForm.dataset.returnTo || 'index.html');
    });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', async event => {
        event.preventDefault();
        const error = document.getElementById('authError');
        error.textContent = '';
        const response = await fetch('api/auth.php?action=register', {method: 'POST', body: new FormData(registerForm)});
        const data = await response.json();
        if (!response.ok) {
            error.textContent = data.error || 'Registration failed.';
            return;
        }
        window.location.replace('index.html');
    });
}

const categoryGrid = document.getElementById('g');
if (categoryGrid) {
    fetch('api/products.php')
        .then(response => response.ok ? response.json() : Promise.reject())
        .then(({products}) => {
            categoryGrid.innerHTML = products.map(product => `<a class="card" href="product.php?sku=${encodeURIComponent(product.sku)}"><div class="thumb"><img src="images/${escapeHtml(product.image)}" alt="${escapeHtml(product.name)}"></div><h3>${escapeHtml(product.name)}</h3><div class="price">$${Number(product.price).toFixed(2)}${product.old_price ? `<s>$${Number(product.old_price).toFixed(2)}</s>` : ''}</div></a>`).join('');
        })
        .catch(() => {
            categoryGrid.innerHTML = '<p>Products could not be loaded.</p>';
        });
}

const addCartButton = document.getElementById('addCart');
if (addCartButton) {
    let productQuantity = 1;
    const productQty = addCartButton.closest('.buy').querySelector('.qty');
    productQty.addEventListener('click', event => {
        if (!event.target.matches('span')) return;
        if (event.target.textContent === '+') productQuantity = Math.min(99, productQuantity + 1);
        if (event.target.textContent === '−') productQuantity = Math.max(1, productQuantity - 1);
        productQty.querySelector('b').textContent = productQuantity;
    });

    addCartButton.addEventListener('click', async () => {
        addCartButton.disabled = true;
        const selectedSize = document.querySelector('.sizes .sel');
        const body = new URLSearchParams({
            product_id: addCartButton.dataset.productId,
            quantity: productQuantity,
            size: selectedSize ? selectedSize.textContent : 'Large',
            color: 'Black'
        });
        try {
            const response = await fetch('api/cart.php', {method: 'POST', body});
            const data = await response.json();
            document.getElementById('cartStatus').textContent = response.ok ? 'Added to cart.' : (data.error || 'Could not add item.');
        } catch {
            document.getElementById('cartStatus').textContent = 'Could not reach the server. Please try again.';
        } finally {
            addCartButton.disabled = false;
        }
    });
}

const cartItems = document.getElementById('it');
const cartSummary = document.getElementById('summary');
if (cartItems && cartSummary) {
    async function loadCart() {
        const response = await fetch('api/cart.php');
        if (!response.ok) {
            window.location.replace('login.php');
            return;
        }
        const data = await response.json();
        const items = data.items;
        cartItems.innerHTML = items.length ? items.map(item => `<div class="it"><div class="im"><img src="images/${escapeHtml(item.image)}" alt=""></div><div class="in"><h3>${escapeHtml(item.name)}</h3><small>Size: <span>${escapeHtml(item.size)}</span></small><small>Color: <span>${escapeHtml(item.color)}</span></small><div class="price">$${Number(item.price).toFixed(2)}</div></div><button class="del" type="button" data-id="${Number(item.id)}">🗑</button><div class="qty"><span data-id="${Number(item.id)}" data-action="minus">−</span><b>${Number(item.quantity)}</b><span data-id="${Number(item.id)}" data-action="plus">+</span></div></div>`).join('') : '<p>Your cart is empty.</p>';
        const subtotal = items.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);
        const discount = subtotal * 0.20;
        const delivery = items.length ? 15 : 0;
        const paymentNotice = new URLSearchParams(window.location.search).get('payment') === 'cancelled'
            ? '<p role="status">Payment was cancelled. Your cart is unchanged.</p>'
            : '';
        cartSummary.innerHTML = `${paymentNotice}<h3>Order Summary</h3><div class="r">Subtotal<b>$${subtotal.toFixed(2)}</b></div><div class="r red">Discount (-20%)<b>-$${discount.toFixed(2)}</b></div><div class="r">Delivery Fee<b>$${delivery.toFixed(2)}</b></div><div class="r tot">Total<b>$${(subtotal - discount + delivery).toFixed(2)}</b></div><button class="btn go" id="checkout" type="button" ${items.length ? '' : 'disabled'}>Go to Checkout →</button>`;
    }

    document.addEventListener('click', async event => {
        if (event.target.matches('.del')) {
            await fetch('api/cart.php', {method: 'DELETE', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: Number(event.target.dataset.id)})});
            loadCart();
            return;
        }
        if (event.target.dataset.action) {
            const item = event.target.closest('.it');
            let quantity = Number(item.querySelector('.qty b').textContent);
            quantity += event.target.dataset.action === 'plus' ? 1 : -1;
            quantity = Math.max(1, Math.min(99, quantity));
            await fetch('api/cart.php', {method: 'PUT', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: Number(event.target.dataset.id), quantity})});
            loadCart();
            return;
        }
        if (event.target.id === 'checkout') {
            const button = event.target;
            button.disabled = true;
            button.textContent = 'Connecting to secure checkout…';
            try {
                const response = await fetch('api/checkout.php', {method: 'POST'});
                const data = await response.json();
                if (!response.ok) throw new Error(data.error || 'Checkout failed.');
                window.location.assign(data.checkout_url);
            } catch (error) {
                alert(error.message || 'Could not reach the payment provider. Please try again.');
                button.disabled = false;
                button.textContent = 'Go to Checkout →';
            }
        }
    });
    loadCart();
}

const newProductForm = document.getElementById('newProductForm');
if (newProductForm) {
    newProductForm.addEventListener('submit', async event => {
        event.preventDefault();
        const status = document.getElementById('productFormStatus');
        const submit = newProductForm.querySelector('button[type="submit"]');
        status.textContent = '';
        submit.disabled = true;
        try {
            const response = await fetch('api/admin-products.php', {
                method: 'POST',
                body: new FormData(newProductForm)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Product could not be added.');
            status.textContent = 'Product added. You can find it in the shop.';
            newProductForm.reset();
        } catch (error) {
            status.textContent = error.message || 'Could not reach the server. Please try again.';
        } finally {
            submit.disabled = false;
        }
    });
}

const paymentStatus = document.getElementById('paymentStatus');
if (paymentStatus) {
    const sessionId = new URLSearchParams(window.location.search).get('session_id');
    if (!sessionId) {
        paymentStatus.textContent = 'No payment session was provided.';
    } else {
        fetch(`api/payment-status.php?session_id=${encodeURIComponent(sessionId)}`)
            .then(async response => {
                const data = await response.json();
                if (!response.ok) throw new Error(data.error || 'Payment status could not be verified.');
                paymentStatus.textContent = data.paid
                    ? `Payment confirmed. Your order number is #${data.order_id}.`
                    : 'Your payment is still processing. Please check again in a moment.';
            })
            .catch(error => {
                paymentStatus.textContent = error.message || 'Payment status could not be verified.';
            });
    }
}
