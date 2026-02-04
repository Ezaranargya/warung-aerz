<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Belanja - Warung Aerz</title>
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

        /* Header Navigation */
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

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        /* Back Button */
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

        /* Shopping Container */
        .shopping-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 1.5rem;
        }

        /* Cart Grid */
        .cart-grid {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 3rem;
            align-items: start;
        }

        /* Product Image */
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

        /* Product Details */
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

        /* Quantity Control */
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

        .qty-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .qty-input {
            width: 80px;
            text-align: center;
            border: 2px solid #0F52BA;
            border-radius: 4px;
            padding: 0.4rem;
            font-size: 1rem;
            font-weight: 600;
        }

        /* Action Button */
        .checkout-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.85rem 2.5rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.3s;
            width: fit-content;
            margin-top: 1rem;
        }

        .checkout-button:hover {
            opacity: 0.9;
        }

        /* Footer */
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

        .footer-section ul li {
            margin-bottom: 0.25rem;
        }

        .footer-section ul li a {
            color: #FFFFFF;
            text-decoration: none;
            opacity: 0.95;
            transition: opacity 0.3s;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .cart-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .shopping-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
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

    <!-- Main Content -->
    <main class="main-content">
        <!-- Back Button -->
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i>
        </a>

        <!-- Shopping Container -->
        <div class="shopping-container">
            <h2 class="section-title">Barang yang di pilih:</h2>

            <div class="cart-grid">
                <!-- Product Image -->
                <div class="product-image-box">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <i class="fas fa-box" style="font-size: 5rem; color: #D0D0D0;"></i>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="product-details">
                    <h3 class="product-name">{{ $product->name }}</h3>

                    <!-- Stock Info -->
                    <div class="product-info-row">
                        <span class="info-label">Stok:</span>
                        <span class="info-value" id="stock-display">{{ $product->stock }}</span>
                    </div>

                    <!-- Quantity Control -->
                    <div class="product-info-row">
                        <span class="info-label">Pcs:</span>
                        <div class="quantity-control">
                            <button class="qty-button" onclick="decreaseQty()">-</button>
                            <input type="number" id="quantity" class="qty-input" value="1" min="1" max="{{ $product->stock }}" readonly>
                            <button class="qty-button" onclick="increaseQty()">+</button>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="product-price">
                        Rp.<span id="total-price">{{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    <!-- Checkout Button -->
                    <form method="GET" action="{{ route('transactions.cart') }}">
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" id="quantity-input" value="1">
                    
                    <button type="submit" class="checkout-button">
                        Lanjutkan
                    </button>
                </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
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
        
        function updateTotal() {
            const qty = parseInt(document.getElementById('quantity').value);
            const total = productPrice * qty;
            
            document.getElementById('total-price').textContent = total.toLocaleString('id-ID');
            document.getElementById('quantity-input').value = qty;
            document.getElementById('total-price-input').value = total;
        }

        function increaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            
            if (currentQty < maxStock) {
                qtyInput.value = currentQty + 1;
                updateTotal();
            }
        }

        function decreaseQty() {
            const qtyInput = document.getElementById('quantity');
            let currentQty = parseInt(qtyInput.value);
            
            if (currentQty > 1) {
                qtyInput.value = currentQty - 1;
                updateTotal();
            }
        }
    </script>
</body>
</html>