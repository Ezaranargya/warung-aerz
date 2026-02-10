<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $category->name }} - Warung Aerz</title>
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
            background-color: #FAFAFA !important;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* NAVBAR UNTUK AUTHENTICATED - WARNA BIRU */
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
            padding: 3rem 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.6rem 1.2rem;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 1.5rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.9;
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .page-title p {
            color: #666666;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        .product-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: all 0.3s;
            border: 1px solid #E0E0E0;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.12);
        }

        /* ✅ DISCOUNT BADGE - Kiri Atas */
        .discount-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background: linear-gradient(135deg, #FF6B35 0%, #FF8C61 100%);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            z-index: 10;
            box-shadow: 0 2px 8px rgba(255, 107, 53, 0.4);
            animation: pulse-discount 2s infinite;
        }

        @keyframes pulse-discount {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .product-image-container {
            width: 100%;
            height: 220px;
            background-color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .product-image-placeholder {
            font-size: 4.5rem;
            color: #D0D0D0;
        }

        .product-info {
            padding: 1.5rem;
        }

        .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.75rem;
            min-height: 2.5rem;
        }

        .product-description {
            font-size: 0.85rem;
            color: #666666;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .product-stock {
            font-size: 0.9rem;
            color: #666666;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .product-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0F52BA;
            margin-bottom: 1rem;
        }

        /* ✅ Price dengan diskon */
        .price-original {
            text-decoration: line-through;
            color: #999;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .price-discounted {
            color: #10B981;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .price-savings {
            font-size: 0.75rem;
            color: #FF6B35;
            font-weight: 600;
        }

        .product-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            width: 100%;
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .product-button:hover {
            opacity: 0.9;
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background-color: #FFFFFF;
            border-radius: 8px;
        }

        .empty-state i {
            font-size: 5rem;
            color: #D0D0D0;
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: #666666;
        }

        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1400px;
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
            line-height: 1.6;
            opacity: 0.95;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.5rem;
        }

        .footer-section ul li a {
            color: #FFFFFF;
            text-decoration: none;
            opacity: 0.95;
            font-size: 0.8rem;
        }

        @media (max-width: 768px) {
            .header-nav {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                gap: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }

            .footer-content {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR UNTUK AUTHENTICATED USERS -->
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
        <!-- Back button ke categories.index -->
        <a href="{{ route('categories.index') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="page-title">
            <h1>Kategori: {{ $category->name }}</h1>
            <p>Silahkan untuk melihat barang yang tersedia di kategori ini</p>
        </div>

        @if($products->count() > 0)
        <div class="product-grid">
            @foreach($products as $product)
            <div class="product-card">
                <!-- ✅ DISCOUNT BADGE - Kiri Atas -->
                @if($product->hasDiscount())
                <div class="discount-badge">
                    <i class="fas fa-tag"></i> {{ $product->discount_label }}
                </div>
                @endif

                <div class="product-image-container">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-image">
                    @else
                        <i class="fas fa-box product-image-placeholder"></i>
                    @endif
                </div>
                
                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <p class="product-description">
                        {{ Str::limit($product->description ?? 'Produk berkualitas dengan harga terjangkau', 100) }}
                    </p>
                    <p class="product-stock">
                        <i class="fas fa-boxes"></i>
                        <span>Stok: {{ $product->stock }}</span>
                    </p>
                    
                    <!-- ✅ PRICE dengan diskon -->
                    @if($product->hasDiscount())
                        <div>
                            <!-- Harga asli (coret) -->
                            <p class="price-original">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </p>
                            <!-- Harga setelah diskon -->
                            <p class="price-discounted">
                                Rp {{ number_format($product->final_price, 0, ',', '.') }}
                            </p>
                            <!-- Hemat -->
                            <p class="price-savings">
                                <i class="fas fa-arrow-down"></i> Hemat Rp {{ number_format($product->discount_amount_rupiah, 0, ',', '.') }}
                            </p>
                        </div>
                    @else
                        <p class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                    
                    <!-- Link ke detail produk untuk authenticated -->
                    <a href="{{ route('products.show', $product->id) }}" class="product-button">
                        <i class="fas fa-eye"></i>
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div style="margin-top: 2rem;">
            {{ $products->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum Ada Produk</h3>
            <p>Belum ada produk dalam kategori {{ $category->name }}</p>
        </div>
        @endif
    </main>

    <!-- Footer untuk authenticated -->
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
                <p>Jl.Citarip barat Kec.Bojongloa kaler</p>
            </div>
        </div>
    </footer>
</body>
</html>