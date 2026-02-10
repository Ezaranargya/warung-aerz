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

        /* Header Navigation */
        .header-nav {
            background-color: #FFFFFF;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-image {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0F52BA;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 3rem 2rem;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        /* Back Button */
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
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.9;
        }

        .back-button i {
            font-size: 1rem;
        }

        .page-title {
            margin-bottom: 2rem;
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
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        /* Product Card */
        .product-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        /* ✅ STOCK BADGE - Kanan Atas */
        .stock-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .stock-badge.stock-safe {
            background-color: #10B981;
            color: white;
        }

        .stock-badge.stock-low {
            background-color: #F59E0B;
            color: white;
            animation: pulse-warning 2s infinite;
        }

        .stock-badge.stock-critical {
            background-color: #EF4444;
            color: white;
            animation: pulse-critical 1.5s infinite;
        }

        .stock-badge.stock-empty {
            background-color: #6B7280;
            color: white;
        }

        @keyframes pulse-warning {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.05);
            }
        }

        @keyframes pulse-critical {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.7;
                transform: scale(1.08);
            }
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
            height: 200px;
            overflow: hidden;
            background-color: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 4px;
        }

        .product-image-placeholder {
            font-size: 4rem;
            color: #D0D0D0;
        }

        .product-info {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
            min-height: 2.5rem;
        }

        .product-description {
            font-size: 0.85rem;
            color: #666666;
            margin-bottom: 1rem;
            line-height: 1.4;
            flex: 1;
        }

        .product-details {
            margin-top: auto;
        }

        /* ✅ STOCK INFO dengan warna */
        .product-stock {
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .product-stock.stock-safe {
            color: #10B981;
        }

        .product-stock.stock-low {
            color: #F59E0B;
        }

        .product-stock.stock-critical {
            color: #EF4444;
        }

        .product-stock.stock-empty {
            color: #6B7280;
        }

        .product-price {
            font-size: 1.2rem;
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
            margin-bottom: 1rem;
        }

        .product-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 5px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: opacity 0.3s;
            width: 100%;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .product-button:hover {
            opacity: 0.9;
        }

        .product-button:disabled {
            background-color: #9CA3AF;
            cursor: not-allowed;
            opacity: 0.6;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background-color: #FFFFFF;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .empty-state i {
            font-size: 4rem;
            color: #D0D0D0;
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            font-size: 1.2rem;
            color: #666666;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #999999;
            font-size: 0.9rem;
        }

        /* Footer */
        .footer {
            background-color: #0F52BA;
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

        /* Responsive */
        @media (max-width: 768px) {
            .header-nav {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .main-content {
                padding: 2rem 1rem;
            }

            .product-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 1.5rem;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
    <header class="header-nav">
        <a href="/" class="logo">
            <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz Logo" class="logo-image">
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Back Button -->
        <a href="/" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="page-title">
            <h1>Kategori: {{ $category->name }}</h1>
            <p>Silahkan untuk melihat barang yang tersedia di kategori ini</p>
        </div>

        <!-- Product Grid -->
        @if($products->count() > 0)
        <div class="product-grid">
            @foreach($products as $product)
            @php
                // ✅ Logika untuk status stok
                $stockStatus = 'safe';
                $stockBadgeText = 'Tersedia';
                $stockIcon = 'fa-check-circle';
                
                if ($product->stock == 0) {
                    $stockStatus = 'empty';
                    $stockBadgeText = 'Habis';
                    $stockIcon = 'fa-times-circle';
                } elseif ($product->stock <= 5) {
                    $stockStatus = 'critical';
                    $stockBadgeText = 'Hampir Habis!';
                    $stockIcon = 'fa-exclamation-triangle';
                } elseif ($product->stock <= 10) {
                    $stockStatus = 'low';
                    $stockBadgeText = 'Stok Terbatas';
                    $stockIcon = 'fa-exclamation-circle';
                }
            @endphp
            
            <div class="product-card">
                <!-- ✅ STOCK BADGE - Kanan Atas -->
                <div class="stock-badge stock-{{ $stockStatus }}">
                    <i class="fas {{ $stockIcon }}"></i>
                    {{ $stockBadgeText }}
                </div>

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
                        {{ Str::limit($product->description ?? 'Tidak ada deskripsi', 80) }}
                    </p>
                    
                    <div class="product-details">
                        <!-- ✅ Stock dengan warna sesuai status -->
                        <p class="product-stock stock-{{ $stockStatus }}">
                            <i class="fas fa-boxes"></i> 
                            Stok: {{ $product->stock }}
                            @if($product->stock <= 5 && $product->stock > 0)
                                <span style="font-size: 0.75rem;">(Segera habis!)</span>
                            @endif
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
                        
                        @if($product->stock > 0)
                            <a href="{{ route('public.products.show', $product->id) }}" class="product-button">
                                <i class="fas fa-eye"></i> Lihat
                            </a>
                        @else
                            <button class="product-button" disabled>
                                <i class="fas fa-ban"></i> Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum Ada Produk</h3>
            <p>Belum ada produk dalam kategori {{ $category->name }}</p>
        </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong. Menyediakan berbagai kebutuhan sehari-hari dengan kualitas terbaik.</p>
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
</body>
</html>