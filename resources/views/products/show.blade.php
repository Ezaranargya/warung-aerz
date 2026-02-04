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
            background-color: #0F52BA;
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 500;
            font-size: 1rem;
            padding: 0.6rem 1.5rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.9;
        }

        .product-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 3rem;
            margin-bottom: 2rem;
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

        .cart-preview-section {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .cart-preview-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        .cart-preview-title {
            font-size: 1.1rem;
            font-weight: 600;
        }

        .cart-count {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .cart-preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .cart-preview-item {
            position: relative;
            background-color: #F5F5F5;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            padding: 0.75rem;
            text-align: center;
        }

        .cart-preview-remove {
            position: absolute;
            top: -6px;
            right: -6px;
            background-color: #FF0000;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.7rem;
        }

        .cart-preview-image {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin: 0 auto 0.5rem;
        }

        .cart-preview-name {
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .cart-preview-qty {
            font-size: 0.7rem;
            color: #666666;
        }

        .cart-preview-actions {
            display: flex;
            gap: 1rem;
        }

        .btn-secondary {
            background-color: #6C757D;
            color: #FFFFFF;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
        }

        .btn-checkout {
            background-color: #28A745;
            flex: 2;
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
            gap: 3rem;
        }

        .footer-section h3 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .footer-section p {
            font-size: 0.8rem;
            opacity: 0.95;
        }

        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
            }

            .cart-preview-grid {
                grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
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
        <!-- ✅ FIXED: Back ke categories.index (authenticated) -->
        <a href="{{ route('categories.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>Kembali
        </a>

        <div class="product-container">
            <div class="product-image-box">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="fas fa-box" style="font-size: 5rem; color: #D0D0D0;"></i>
                @endif
            </div>

            <div class="product-details">
                <h3 class="product-name">{{ $product->name }}</h3>
                <p class="product-description">{{ $product->description ?? 'Tidak ada deskripsi' }}</p>

                <div class="product-info-row">
                    <span class="info-label">Stok:</span>
                    <span class="info-value" id="stock-display">{{ $product->stock }}</span>
                </div>

                <div class="product-info-row">
                    <span class="info-label">Pcs:</span>
                    <div class="quantity-control">
                        <input type="number" id="quantity" class="qty-input" value="1" min="1" max="{{ $product->stock }}" readonly>
                        <button class="qty-button" onclick="decreaseQty()">-</button>
                        <button class="qty-button" onclick="increaseQty()">+</button>
                    </div>
                </div>

                <div class="product-price">
                    Rp.<span id="item-price">{{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <div class="action-buttons">
                    <button class="btn-primary" onclick="addToCart()">
                        <i class="fas fa-shopping-cart"></i> Tambahkan ke Keranjang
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
    // Handle form submission
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const customerName = document.getElementById('customer_name').value.trim();
        
        if (!customerName) {
            alert('Nama pelanggan harus diisi!');
            return;
        }

        // Disable submit button to prevent double submission
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        // Submit form using fetch
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            
            // ✅ CLEAR CART dari sessionStorage setelah berhasil
            sessionStorage.removeItem('cartItems');
            
            return response.json().catch(() => {
                // If response is not JSON (redirect), show success modal
                document.getElementById('successModal').classList.add('active');
            });
        })
        .then(data => {
            // Show success modal
            document.getElementById('successModal').classList.add('active');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan. Silakan coba lagi.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
        });
    });

    // Close modal when clicking outside
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) {
            // ✅ CLEAR CART sebelum redirect
            sessionStorage.removeItem('cartItems');
            window.location.href = '/';
        }
    });
    
    // ✅ CLEAR CART saat klik button "Kembali ke Landing Page"
    document.querySelector('.modal-link').addEventListener('click', function(e) {
        e.preventDefault();
        sessionStorage.removeItem('cartItems');
        window.location.href = '/';
    });
</script>
</body>
</html>