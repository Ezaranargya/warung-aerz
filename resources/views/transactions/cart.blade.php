<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - Warung Aerz</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #E8E8E8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header-nav {
            background-color: #0F52BA;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .logo {
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-menu a {
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav-menu a:hover {
            opacity: 0.8;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #000000;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.7;
        }

        .cart-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 3rem;
        }

        .product-image-box {
            width: 100%;
            aspect-ratio: 1;
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .product-image-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .product-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: #000000;
        }

        .product-description {
            font-size: 0.95rem;
            color: #666666;
            line-height: 1.6;
        }

        .product-info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-label {
            font-size: 1rem;
            color: #000000;
            font-weight: 500;
        }

        .info-value {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.4rem 1rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 1rem;
            min-width: 60px;
            text-align: center;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 600;
            color: #000000;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-button {
            background-color: #E0E0E0;
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 4px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000000;
        }

        .qty-button:hover {
            background-color: #D0D0D0;
        }

        .qty-input {
            width: 60px;
            text-align: center;
            border: 2px solid #0F52BA;
            border-radius: 4px;
            padding: 0.4rem;
            font-size: 1rem;
            font-weight: 600;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn-primary {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.85rem 2.5rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .cart-items-section {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #E0E0E0;
        }

        .cart-items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .cart-item-card {
            position: relative;
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
        }

        .remove-item {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #FF0000;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            transition: opacity 0.3s;
        }

        .remove-item:hover {
            opacity: 0.8;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin: 0 auto 0.5rem;
        }

        .cart-item-name {
            font-size: 0.8rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.25rem;
        }

        .cart-item-qty {
            font-size: 0.75rem;
            color: #666666;
        }

        .add-product-card {
            position: relative;
            background-color: #F5F5F5;
            border: 2px dashed #0F52BA;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            min-height: 140px;
        }

        .add-product-card:hover {
            background-color: #E8F0FF;
            border-color: #0D4199;
        }

        .add-icon {
            width: 50px;
            height: 50px;
            background-color: #0F52BA;
            color: #FFFFFF;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 0.5rem;
            transition: transform 0.3s;
        }

        .add-product-card:hover .add-icon {
            transform: scale(1.1);
        }

        .add-text {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0F52BA;
        }

        .total-section {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1rem 1.5rem;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 4rem;
        }

        .footer-section h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .footer-section p {
            font-size: 0.8rem;
            color: #FFFFFF;
            opacity: 0.95;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li a {
            color: #FFFFFF;
            text-decoration: none;
            opacity: 0.95;
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .cart-items-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }
        }
    </style>
</head>
<body>
    <header class="header-nav">
        <div class="logo">Warung Aerz</div>
        <nav>
            <ul class="nav-menu">
                <li><a href="{{ route('dashboard') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                            Logout
                        </a>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="main-content">
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>

        <div class="cart-container">
            <div class="product-image-box">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="fas fa-box" style="font-size: 5rem; color: #D0D0D0;"></i>
                @endif
            </div>

            <div class="product-details">
                <h3 class="product-name">{{ $product->name }}</h3>
                
                <p class="product-description">{{ $product->description }}</p>

                <div class="product-info-row">
                    <span class="info-label">Stok:</span>
                    <span class="info-value" id="stock-display">{{ $product->stock }}</span>
                </div>

                <div class="product-info-row">
                    <span class="info-label">Pcs:</span>
                    <div class="quantity-control">
                        <input type="number" id="quantity" class="qty-input" value="{{ $quantity }}" min="1" max="{{ $product->stock }}" readonly>
                        <button class="qty-button" onclick="decreaseQty()">-</button>
                        <button class="qty-button" onclick="increaseQty()">+</button>
                    </div>
                </div>

                <div class="product-price">
                    Rp.<span id="item-price">{{ number_format($product->price * $quantity, 0, ',', '.') }}</span>
                </div>

                <div class="action-buttons">
                    <button class="btn-primary" onclick="addToCartList()">
                        Pilih barang
                    </button>
                </div>

                <div class="cart-items-section" id="cart-section" style="display: none;">
                    <div class="cart-items-grid" id="cart-items"></div>

                    <div class="total-section">
                        <span>Total barang</span>
                        <span id="total-amount">Rp.0</span>
                    </div>

                    <!-- ✅ FORM DIPERBAIKI DENGAN VALIDASI -->
                    <form method="POST" action="{{ route('transactions.summary') }}" id="checkout-form" style="margin-top: 1rem;" onsubmit="return validateFormBeforeSubmit(event)">
                        @csrf
                        <input type="hidden" name="cart_data" id="cart-data">
                        <button type="submit" class="btn-primary" style="width: 100%;" id="checkout-btn">
                            Total barang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong</p>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Alamat kami</h3>
                <p>Jl.Citarip barat Kec.Bojongkolor kaler</p>
            </div>
        </div>
    </footer>

    <script>
        const productPrice = {{ $product->price }};
        const maxStock = {{ $product->stock }};
        const productId = {{ $product->id }};
        const productName = "{{ $product->name }}";
        const productImage = "{{ $product->image ? asset('storage/' . $product->image) : '' }}";
        const isLoggedIn = {{ auth()->check() ? 'true' : 'false' }};
        
        let cartItems = [];

        // ✅ Clear cart jika bukan dari categories
        (function() {
            const urlParams = new URLSearchParams(window.location.search);
            const referrer = document.referrer;
            
            if (!urlParams.has('retain_cart') && !referrer.includes('/categories')) {
                sessionStorage.removeItem('cartItems');
                localStorage.removeItem('cartItems');
                console.log('Cart cleared - fresh start');
            }
        })();

        // ✅ Load cart dari sessionStorage
        window.addEventListener('DOMContentLoaded', function() {
            const savedCart = sessionStorage.getItem('cartItems');
            if (savedCart) {
                try {
                    cartItems = JSON.parse(savedCart);
                    renderCart();
                    console.log('Cart loaded:', cartItems);
                } catch(e) {
                    console.error('Error loading cart:', e);
                    cartItems = [];
                }
            }
        });

        // ✅ VALIDASI FORM SEBELUM SUBMIT
        function validateFormBeforeSubmit(e) {
            console.log('=== FORM VALIDATION STARTED ===');
            
            // 1. Cek login status
            if (!isLoggedIn) {
                e.preventDefault();
                alert('Sesi Anda telah berakhir. Silakan login kembali.');
                window.location.href = '{{ route("login") }}';
                return false;
            }
            
            // 2. Cek cart data
            const cartData = document.getElementById('cart-data').value;
            if (!cartData || cartData === '[]' || cartData === '') {
                e.preventDefault();
                alert('Keranjang kosong! Silakan pilih produk terlebih dahulu.');
                return false;
            }
            
            // 3. Cek CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            if (!csrfToken) {
                e.preventDefault();
                alert('Token keamanan tidak ditemukan. Silakan refresh halaman.');
                return false;
            }
            
            console.log('=== VALIDATION PASSED ===');
            console.log('Cart Data:', cartData);
            console.log('CSRF Token:', csrfToken);
            console.log('Submitting to:', '{{ route("transactions.summary") }}');
            
            // Disable button to prevent double submit
            const btn = document.getElementById('checkout-btn');
            btn.disabled = true;
            btn.textContent = 'Memproses...';
            
            return true;
        }

        function updateItemPrice() {
            const qty = parseInt(document.getElementById('quantity').value);
            const total = productPrice * qty;
            document.getElementById('item-price').textContent = total.toLocaleString('id-ID');
        }

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            
            if (currentQty < maxStock) {
                qtyInput.value = currentQty + 1;
                updateItemPrice();
            }
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
                updateItemPrice();
            }
        }

        function addToCartList() {
            const qty = parseInt(document.getElementById('quantity').value);
            
            const textarea = document.createElement('textarea');
            textarea.innerHTML = productName;
            const decodedName = textarea.value;
            
            const existingIndex = cartItems.findIndex(item => item.id === productId);
            
            if (existingIndex > -1) {
                cartItems[existingIndex].quantity += qty;
            } else {
                cartItems.push({
                    id: productId,
                    name: decodedName,
                    price: productPrice,
                    quantity: qty,
                    image: productImage
                });
            }
            
            sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
            console.log('Cart saved:', cartItems);
            
            renderCart();
            document.getElementById('quantity').value = 1;
            updateItemPrice();
        }

        function removeFromCart(index) {
            cartItems.splice(index, 1);
            
            if (cartItems.length > 0) {
                sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
            } else {
                sessionStorage.removeItem('cartItems');
            }
            
            renderCart();
        }

        function addMoreProducts() {
            sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
            window.location.href = "{{ route('categories.index') }}?retain_cart=1";
        }

        function renderCart() {
            const cartSection = document.getElementById('cart-section');
            const cartItemsContainer = document.getElementById('cart-items');
            const totalAmountElement = document.getElementById('total-amount');
            
            if (cartItems.length === 0) {
                cartSection.style.display = 'none';
                return;
            }
            
            cartSection.style.display = 'block';
            cartItemsContainer.innerHTML = '';
            let total = 0;
            
            cartItems.forEach((item, index) => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                
                const itemCard = `
                    <div class="cart-item-card">
                        <button type="button" class="remove-item" onclick="removeFromCart(${index})">×</button>
                        ${item.image ? `<img src="${item.image}" class="cart-item-image" alt="${item.name}">` : '<i class="fas fa-box" style="font-size: 2rem; color: #D0D0D0; margin-bottom: 0.5rem;"></i>'}
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-qty">Pcs: ${item.quantity}</div>
                    </div>
                `;
                cartItemsContainer.innerHTML += itemCard;
            });
            
            const addProductCard = `
                <div class="add-product-card" onclick="addMoreProducts()">
                    <div class="add-icon">+</div>
                    <div class="add-text">Tambah Produk</div>
                </div>
            `;
            cartItemsContainer.innerHTML += addProductCard;
            
            totalAmountElement.textContent = 'Rp.' + total.toLocaleString('id-ID');
            document.getElementById('cart-data').value = JSON.stringify(cartItems);
        }
    </script>
</body>
</html>