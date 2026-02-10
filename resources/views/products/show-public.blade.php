<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} - Warung Aerz</title>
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
            background-color: #FAFAFA;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header-nav {
            background-color: #FFFFFF;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-bottom: 1px solid #E8E8E8;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: #F5F5F5;
            border: 2px solid #FFFFFF;
            border-radius: 8px;
            overflow: hidden;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            color: #2563EB;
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
            background-color: #2563EB;
            color: #FFFFFF;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: all 0.3s;
        }

        .back-button:hover {
            background-color: #1D4ED8;
        }

        .product-container {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 3rem;
            margin-bottom: 2rem;
        }

        .product-image-box {
            width: 100%;
            aspect-ratio: 1;
            background-color: #FFFFFF;
            border: 2px solid #E8E8E8;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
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
            font-size: 1.75rem;
            font-weight: 700;
            color: #000000;
        }

        .product-description {
            font-size: 1rem;
            color: #666666;
            line-height: 1.6;
        }

        .product-info-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .info-label {
            font-size: 1.05rem;
            color: #000000;
            font-weight: 600;
        }

        .info-value {
            background-color: #2563EB;
            color: #FFFFFF;
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .product-price {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2563EB;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-button {
            background-color: #E8E8E8;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000000;
            font-weight: 600;
        }

        .qty-button:hover {
            background-color: #2563EB;
            color: white;
        }

        .qty-input {
            width: 90px;
            text-align: center;
            border: 2px solid #2563EB;
            border-radius: 8px;
            padding: 0.5rem;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .unit-badge {
            background-color: #F3F4F6;
            color: #374151;
            padding: 0.4rem 0.9rem;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn-primary {
            background-color: #2563EB;
            color: #FFFFFF;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.05rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-primary:hover {
            background-color: #1D4ED8;
            transform: translateY(-2px);
        }

        .cart-preview-section {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .cart-preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .cart-preview-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #000000;
        }

        .cart-count {
            background-color: #2563EB;
            color: #FFFFFF;
            padding: 0.3rem 0.9rem;
            border-radius: 20px;
            font-size: 0.95rem;
            font-weight: 700;
        }

        .cart-preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .cart-preview-item {
            position: relative;
            background-color: #FFFFFF;
            border: 2px solid #E8E8E8;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            transition: all 0.3s;
        }

        .cart-preview-item:hover {
            border-color: #2563EB;
            transform: translateY(-3px);
        }

        .cart-preview-remove {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #EF4444;
            color: #FFFFFF;
            border: 3px solid #FFFFFF;
            border-radius: 50%;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 700;
            transition: all 0.3s;
        }

        .cart-preview-remove:hover {
            background-color: #DC2626;
            transform: scale(1.1);
        }

        .cart-preview-image {
            width: 60px;
            height: 60px;
            object-fit: contain;
            margin: 0 auto 0.75rem;
        }

        .cart-preview-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cart-preview-qty {
            font-size: 0.8rem;
            color: #666666;
            font-weight: 600;
        }

        .cart-preview-actions {
            display: flex;
            gap: 1rem;
        }

        .btn-secondary {
            background-color: #6B7280;
            color: #FFFFFF;
            border: none;
            padding: 0.9rem 2rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-secondary:hover {
            background-color: #4B5563;
        }

        .btn-checkout {
            background-color: #10B981;
            flex: 2;
        }

        .btn-checkout:hover {
            background-color: #059669;
        }

        .empty-cart-message {
            text-align: center;
            padding: 2rem;
            color: #999999;
            font-size: 1rem;
        }

        .footer {
            background-color: #2563EB;
            color: #FFFFFF;
            padding: 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1.5fr;
            gap: 3rem;
        }

        .footer-section h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .footer-section p {
            font-size: 0.9rem;
            line-height: 1.6;
            opacity: 0.95;
        }

        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
            }

            .cart-preview-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header-nav">
        <a href="/" class="logo">
            <div class="logo-icon">
                <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz">
            </div>
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <main class="main-content">
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="product-container">
            <div class="product-image-box">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="fas fa-box" style="font-size: 6rem; color: #D0D0D0;"></i>
                @endif
            </div>

            <div class="product-details">
                <h3 class="product-name">{{ $product->name }}</h3>
                
                <p class="product-description">{{ $product->description ?? 'Produk berkualitas dengan harga terjangkau' }}</p>

                <div class="product-info-row">
                    <span class="info-label">Stok:</span>
                    <span class="info-value" id="stock-display">{{ $product->stock }} {{ $product->unit_label }}</span>
                </div>

                <div class="product-info-row">
                    <span class="info-label">Satuan:</span>
                    <span class="unit-badge">{{ $product->unit_label }}</span>
                </div>

                <div class="product-info-row">
                    <span class="info-label">Min. Pembelian:</span>
                    <span class="unit-badge">{{ $product->min_order }} {{ $product->unit_label }}</span>
                </div>

                <div class="product-info-row">
                    <span class="info-label">Jumlah:</span>
                    <div class="quantity-control">
                        <button class="qty-button" onclick="decreaseQty()">-</button>
                        <input type="number" id="quantity" class="qty-input" value="{{ $product->min_order }}" 
                               min="{{ $product->min_order }}" 
                               max="{{ $product->stock }}" 
                               step="{{ $product->min_order }}">
                        <button class="qty-button" onclick="increaseQty()">+</button>
                        <span class="unit-badge">{{ $product->unit_label }}</span>
                    </div>
                </div>

                <!-- Ganti bagian product-price dengan kode berikut -->

                @if($product->hasDiscount())
                    <!-- Jika ada diskon -->
                    <div style="margin-bottom: 1.5rem;">
                        <!-- Discount Badge -->
                        <div style="display: inline-block; background: linear-gradient(135deg, #FF6B35 0%, #FF8C61 100%); color: white; padding: 0.5rem 1.2rem; border-radius: 25px; font-weight: 700; font-size: 0.95rem; margin-bottom: 1rem; box-shadow: 0 3px 10px rgba(255, 107, 53, 0.3);">
                            <i class="fas fa-tag"></i> DISKON {{ $product->discount_label }}
                        </div>
                        
                        <!-- Price comparison -->
                        <div class="product-info-row" style="align-items: flex-start;">
                            <span class="info-label">Harga:</span>
                            <div>
                                <!-- Original Price (crossed out) -->
                                <div style="text-decoration: line-through; color: #999999; font-size: 1.1rem; margin-bottom: 0.25rem;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </div>
                                
                                <!-- Discounted Price (highlighted) -->
                                <div style="font-size: 1.75rem; font-weight: 700; color: #10B981;">
                                    Rp {{ number_format($product->final_price, 0, ',', '.') }}
                                    <span style="font-size: 0.9rem; color: #666;"> / {{ $product->unit_label }}</span>
                                </div>
                                
                                <!-- Savings amount -->
                                <div style="font-size: 0.85rem; color: #FF6B35; font-weight: 600; margin-top: 0.25rem;">
                                    <i class="fas fa-arrow-down"></i> Hemat Rp {{ number_format($product->discount_amount_rupiah, 0, ',', '.') }}!
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Jika tidak ada diskon (harga normal) -->
                    <div class="product-price">
                        Rp <span id="item-price">{{ number_format($product->price, 0, ',', '.') }}</span> / {{ $product->unit_label }}
                    </div>
                @endif

                <!-- Update JavaScript untuk handle harga dengan diskon -->
                <script>
                    // Update variable harga
                    const productPrice = {{ $product->final_price ?? $product->price }}; // Gunakan final_price jika ada diskon
                    const originalPrice = {{ $product->price }};
                    const hasDiscount = {{ $product->hasDiscount() ? 'true' : 'false' }};
                    
                    // ... kode lainnya tetap sama ...
                </script>

                <!-- Style tambahan untuk discount badge animasi -->
                <style>
                @keyframes pulse-discount {
                    0%, 100% {
                        transform: scale(1);
                    }
                    50% {
                        transform: scale(1.05);
                    }
                }

                .discount-badge-animated {
                    animation: pulse-discount 2s infinite;
                }
                </style>

                <div class="action-buttons">
                    <button class="btn-primary" onclick="addToCart()">
                        <i class="fas fa-shopping-cart"></i> 
                        Tambahkan ke Keranjang
                    </button>
                </div>
            </div>
        </div>

        <div class="cart-preview-section" id="cart-preview" style="display: none;">
            <div class="cart-preview-header">
                <h3 class="cart-preview-title">Barang yang Dipilih</h3>
                <span class="cart-count" id="cart-count">0</span>
            </div>

            <div class="cart-preview-grid" id="cart-preview-grid"></div>

            <div class="cart-preview-actions">
                <button class="btn-secondary" onclick="continueShopping()">
                    <i class="fas fa-plus"></i> Tambah Produk
                </button>
                <button class="btn-primary btn-checkout" onclick="checkout()">
                    <i class="fas fa-check"></i> Total Barang
                </button>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong.</p>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>
                    Telp: (+62) 878-3444-2176<br>
                    Email: warungaerz@gmail.com
                </p>
            </div>
            <div class="footer-section">
                <h3>Alamat Kami</h3>
                <p>Jl. Citarip Barat<br>Kec. Bojongloa Kaler<br>Kota Bandung</p>
            </div>
        </div>
    </footer>

    <script>
        const productPrice = {{ $product->price }};
        const maxStock = {{ $product->stock }};
        const minOrder = {{ $product->min_order }};
        const productId = {{ $product->id }};
        const productName = "{{ $product->name }}";
        const productImage = "{{ $product->image ? asset('storage/' . $product->image) : '' }}";
        const productUnit = "{{ $product->unit_label }}";
        
        let cartItems = [];

        window.addEventListener('DOMContentLoaded', function() {
            const savedCart = sessionStorage.getItem('cartItems');
            if (savedCart) {
                cartItems = JSON.parse(savedCart);
                renderCartPreview();
            }
        });

        function updateItemPrice() {
            const qty = parseFloat(document.getElementById('quantity').value);
            const total = productPrice * qty;
            document.getElementById('item-price').textContent = total.toLocaleString('id-ID');
        }

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseFloat(qtyInput.value);
            
            if (currentQty + minOrder <= maxStock) {
                qtyInput.value = (currentQty + minOrder).toFixed(2).replace(/\.?0+$/, '');
                updateItemPrice();
            }
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseFloat(qtyInput.value);
            
            if (currentQty - minOrder >= minOrder) {
                qtyInput.value = (currentQty - minOrder).toFixed(2).replace(/\.?0+$/, '');
                updateItemPrice();
            }
        }

        // Validasi input manual
        document.getElementById('quantity').addEventListener('change', function() {
            let value = parseFloat(this.value);
            
            if (isNaN(value) || value < minOrder) {
                this.value = minOrder;
            } else if (value > maxStock) {
                this.value = maxStock;
            } else {
                // Bulatkan ke kelipatan minOrder terdekat
                const multiplier = Math.round(value / minOrder);
                this.value = (multiplier * minOrder).toFixed(2).replace(/\.?0+$/, '');
            }
            
            updateItemPrice();
        });

        function addToCart() {
            const qty = parseFloat(document.getElementById('quantity').value);
            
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
                    unit: productUnit,
                    image: productImage
                });
            }
            
            sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
            
            document.getElementById('quantity').value = minOrder;
            updateItemPrice();
            
            renderCartPreview();
            
            document.getElementById('cart-preview').scrollIntoView({ behavior: 'smooth' });
        }

        function removeFromCart(index) {
            cartItems.splice(index, 1);
            sessionStorage.setItem('cartItems', JSON.stringify(cartItems));
            renderCartPreview();
        }

        function renderCartPreview() {
            const cartPreview = document.getElementById('cart-preview');
            const cartPreviewGrid = document.getElementById('cart-preview-grid');
            const cartCount = document.getElementById('cart-count');
            
            if (cartItems.length === 0) {
                cartPreview.style.display = 'none';
                return;
            }
            
            cartPreview.style.display = 'block';
            
            const totalItems = cartItems.reduce((sum, item) => sum + parseFloat(item.quantity), 0);
            cartCount.textContent = totalItems.toFixed(2).replace(/\.?0+$/, '');
            
            cartPreviewGrid.innerHTML = '';
            
            cartItems.forEach((item, index) => {
                const displayQty = parseFloat(item.quantity).toFixed(2).replace(/\.?0+$/, '');
                const itemCard = document.createElement('div');
                itemCard.className = 'cart-preview-item';
                itemCard.innerHTML = `
                    <button type="button" class="cart-preview-remove" onclick="removeFromCart(${index})">×</button>
                    ${item.image ? `<img src="${item.image}" class="cart-preview-image" alt="${item.name}">` : '<i class="fas fa-box" style="font-size: 2.5rem; color: #D0D0D0; margin: 0.75rem auto;"></i>'}
                    <div class="cart-preview-name" title="${item.name}">${item.name}</div>
                    <div class="cart-preview-qty">${displayQty} ${item.unit || 'pcs'}</div>
                `;
                cartPreviewGrid.appendChild(itemCard);
            });
        }

        function continueShopping() {
            window.location.href = "/";
        }

        function checkout() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('public.cart.summary') }}";
            
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            const cartInput = document.createElement('input');
            cartInput.type = 'hidden';
            cartInput.name = 'cart_data';
            cartInput.value = JSON.stringify(cartItems);
            form.appendChild(cartInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>