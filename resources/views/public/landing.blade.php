<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warung Aerz - Belanja Kebutuhan Sehari-hari</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        /* ===== HEADER ===== */
        .header {
            background-color: #FFFFFF;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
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
            transition: transform 0.3s;
        }

        .logo:hover .logo-image {
            transform: rotate(5deg) scale(1.05);
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0F52BA;
        }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, #0F52BA 0%, #1a6dd9 100%);
            color: #FFFFFF;
            padding: 4rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-text {
            animation: fadeInLeft 0.8s ease-out;
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-text h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
        }

        .hero-text .highlight {
            color: #FFD700;
        }

        .hero-text p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            line-height: 1.6;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .cta-button {
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .cta-primary {
            background-color: #FFFFFF;
            color: #0F52BA;
            box-shadow: 0 4px 15px rgba(255,255,255,0.3);
        }

        .cta-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255,255,255,0.4);
        }

        .cta-secondary {
            background-color: transparent;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
        }

        .cta-secondary:hover {
            background-color: rgba(255,255,255,0.1);
            transform: translateY(-3px);
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
            animation: fadeInRight 0.8s ease-out;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .hero-illustration {
            width: 100%;
            max-width: 500px;
            height: auto;
            filter: drop-shadow(0 10px 30px rgba(0,0,0,0.2));
        }

        /* ===== PRODUCT CAROUSEL BANNER SECTION ===== */
        .carousel-banner-section {
            background-color: #F5F5F5;
            padding: 4rem 2rem;
            overflow: hidden;
        }

        .carousel-banner-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-header h2 {
            font-size: 2rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .section-header p {
            color: #666666;
            font-size: 1rem;
        }

        .carousel-banner-wrapper {
            position: relative;
            overflow: visible;
            padding: 1rem 0;
            margin: 0 -2rem;
        }

        .carousel-banner-track {
            display: flex;
            gap: 2rem;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform;
            padding: 0 calc((100% - 900px) / 2);
        }

        .banner-slide {
            flex: 0 0 900px;
            max-width: 900px;
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 280px;
            cursor: pointer;
            transition: all 0.4s;
            text-decoration: none;
            display: block;
            opacity: 0.4;
            transform: scale(0.85);
        }

        .banner-slide.active-slide {
            opacity: 1;
            transform: scale(1);
            z-index: 2;
        }

        .banner-slide:hover {
            opacity: 0.6;
        }

        .banner-slide.active-slide:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 40px rgba(0,0,0,0.3);
        }

        .banner-slide-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .banner-slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to right, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.3) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
            color: #FFFFFF;
        }

        .banner-badge {
            display: inline-block;
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: #FFFFFF;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
            width: fit-content;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .banner-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .banner-price {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: #FFD700;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }

        .banner-btn {
            background-color: #FFFFFF;
            color: #0F52BA;
            padding: 0.9rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            width: fit-content;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .banner-btn:hover {
            background-color: #0F52BA;
            color: #FFFFFF;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .carousel-dots {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            margin-top: 2rem;
        }

        .carousel-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: #D9D9D9;
            cursor: pointer;
            transition: all 0.3s;
        }

        .carousel-dot.active {
            background-color: #0F52BA;
            width: 32px;
            border-radius: 6px;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: #0F52BA;
            transition: all 0.3s;
            z-index: 10;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
        }

        .carousel-nav:hover {
            background-color: #0F52BA;
            color: #FFFFFF;
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-nav.prev {
            left: 1rem;
        }

        .carousel-nav.next {
            right: 1rem;
        }

        .carousel-nav:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .carousel-nav:disabled:hover {
            background-color: rgba(255, 255, 255, 0.9);
            color: #0F52BA;
            transform: translateY(-50%);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            padding: 3rem 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .page-title {
            margin-bottom: 3rem;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-title h2 {
            font-size: 2rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.75rem;
        }

        .page-title p {
            color: #666666;
            font-size: 1.1rem;
        }

        /* ===== CATEGORY GRID ===== */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .category-card {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
            opacity: 0;
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .category-card:nth-child(1) { animation-delay: 0.1s; }
        .category-card:nth-child(2) { animation-delay: 0.2s; }
        .category-card:nth-child(3) { animation-delay: 0.3s; }
        .category-card:nth-child(4) { animation-delay: 0.4s; }

        .category-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            border-color: #0F52BA;
        }

        .category-icon-box {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            transition: all 0.3s;
        }

        .category-card:hover .category-icon-box {
            transform: scale(1.05) rotate(5deg);
        }

        .category-icon-box i {
            font-size: 4rem;
            transition: transform 0.3s;
        }

        .category-card:hover .category-icon-box i {
            transform: scale(1.1);
        }

        .product-count-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            background-color: #FF4D4F;
            color: #FFFFFF;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(255, 77, 79, 0.4);
            border: 3px solid #FFFFFF;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }

        .product-count-badge.empty-badge {
            background-color: #D9D9D9;
            color: #666666;
            animation: none;
        }

        .category-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #000000;
            text-align: center;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666666;
            font-size: 0.9rem;
        }

        .product-info i {
            color: #0F52BA;
        }

        .product-count {
            font-weight: 600;
            color: #000000;
        }

        .category-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.75rem 2.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }

        .category-button:hover {
            background-color: #0D47A1;
            transform: scale(1.02);
            box-shadow: 0 4px 12px rgba(15, 82, 186, 0.3);
        }

        /* ===== FOOTER ===== */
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

        /* ===== AUDIO PLAYER ===== */
        .audio-player {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 1000;
        }

        .audio-toggle {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0F52BA 0%, #1a6dd9 100%);
            border: none;
            color: #FFFFFF;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(15, 82, 186, 0.4);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .audio-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(15, 82, 186, 0.6);
        }

        .audio-toggle.playing {
            animation: pulse-audio 1.5s infinite;
        }

        @keyframes pulse-audio {
            0%, 100% {
                box-shadow: 0 4px 15px rgba(15, 82, 186, 0.4);
            }
            50% {
                box-shadow: 0 4px 25px rgba(15, 82, 186, 0.8);
            }
        }

        .audio-toggle.muted {
            background: linear-gradient(135deg, #666666 0%, #999999 100%);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 2rem;
            }

            .hero-text p {
                font-size: 1rem;
            }

            .hero-cta {
                justify-content: center;
            }

            .hero-image {
                order: -1;
            }

            .page-title h2 {
                font-size: 1.5rem;
            }

            .page-title p {
                font-size: 1rem;
            }

            .carousel-banner-wrapper {
                margin: 0 -1rem;
            }

            .carousel-banner-track {
                padding: 0 calc((100% - 280px) / 2);
            }

            .banner-slide {
                flex: 0 0 280px;
                max-width: 280px;
                height: 200px;
            }

            .banner-slide-overlay {
                padding: 1.5rem;
            }

            .banner-title {
                font-size: 1.3rem;
            }

            .banner-price {
                font-size: 1.2rem;
            }

            .banner-btn {
                padding: 0.7rem 1.5rem;
                font-size: 0.9rem;
            }

            .carousel-nav {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .carousel-nav.prev {
                left: 0.5rem;
            }

            .carousel-nav.next {
                right: 0.5rem;
            }

            .category-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .audio-player {
                bottom: 1rem;
                right: 1rem;
            }

            .audio-toggle {
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <a href="/" class="logo">
            <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz Logo" class="logo-image">
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Belanja Kebutuhan <span class="highlight">Sehari-hari</span> Lebih Mudah</h1>
                <p>Warung Aerz menyediakan berbagai produk berkualitas dengan harga terjangkau. Dari sembako hingga perlengkapan mandi, semua ada di sini!</p>
                <div class="hero-cta">
                    <a href="#categories" class="cta-button cta-primary">
                        <i class="fas fa-shopping-cart"></i>
                        Mulai Belanja
                    </a>
                    <a href="#featured" class="cta-button cta-secondary">
                        <i class="fas fa-star"></i>
                        Produk Unggulan
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <svg class="hero-illustration" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                    <rect x="150" y="200" width="200" height="150" fill="#FFD700" rx="10"/>
                    <path d="M 150 210 Q 250 180 350 210" fill="none" stroke="#FFA500" stroke-width="4"/>
                    <circle cx="200" cy="260" r="25" fill="#FF6B35"/>
                    <circle cx="250" cy="250" r="30" fill="#52C41A"/>
                    <circle cx="300" cy="265" r="28" fill="#1890FF"/>
                    <path d="M 180 200 Q 250 150 320 200" fill="none" stroke="#FFD700" stroke-width="8" stroke-linecap="round"/>
                    <circle cx="100" cy="150" r="5" fill="#FFFFFF" opacity="0.8"/>
                    <circle cx="380" cy="180" r="4" fill="#FFFFFF" opacity="0.8"/>
                    <circle cx="120" cy="280" r="3" fill="#FFFFFF" opacity="0.8"/>
                    <circle cx="400" cy="250" r="6" fill="#FFFFFF" opacity="0.8"/>
                </svg>
            </div>
        </div>
    </section>

    <!-- Product Carousel Banner Section -->
    <section class="carousel-banner-section" id="featured">
        <div class="carousel-banner-container">
            <div class="section-header">
                <h2>🌟 Produk Pilihan Kami</h2>
                <p>Produk unggulan dengan penawaran terbaik</p>
            </div>
            
            <div class="carousel-banner-wrapper">
                <button class="carousel-nav prev" id="prevBtn" onclick="moveBanner(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="carousel-banner-track" id="bannerTrack">
                    @foreach($featuredProducts as $product)
                    <a href="{{ route('public.products.show', $product->id) }}" class="banner-slide" data-save-music-state>
                        @if($product->banner_image)
                            <img src="{{ asset('storage/' . $product->banner_image) }}" alt="{{ $product->name }}" class="banner-slide-image">
                        @elseif($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="banner-slide-image">
                        @else
                            <img src="https://via.placeholder.com/1200x400/0F52BA/FFFFFF?text={{ urlencode($product->name) }}" alt="{{ $product->name }}" class="banner-slide-image">
                        @endif
                        
                        <div class="banner-slide-overlay">
                            <span class="banner-badge">{{ $product->category->name }}</span>
                            <div class="banner-title">{{ $product->name }}</div>
                            <div class="banner-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <button class="banner-btn">See details</button>
                        </div>
                    </a>
                    @endforeach
                </div>
                
                <button class="carousel-nav next" id="nextBtn" onclick="moveBanner(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="carousel-dots" id="carouselDots"></div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content" id="categories">
        <div class="page-title">
            <h2>Kategori Produk</h2>
            <p>Pilih kategori untuk melihat produk yang tersedia</p>
        </div>

        <!-- Category Grid -->
        <div class="category-grid">
            @foreach($categories as $category)
            <a href="{{ route('public.categories.show', $category->id) }}" class="category-card" data-save-music-state>
                @if(strtolower($category->name) == 'makanan')
                    <div class="category-icon-box" style="background-color: #FFF5E6;">
                        <i class="fas fa-hamburger" style="color: #FF6B35;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(strtolower($category->name) == 'minuman')
                    <div class="category-icon-box" style="background-color: #E6F7FF;">
                        <i class="fas fa-coffee" style="color: #1890FF;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(strtolower($category->name) == 'sembako')
                    <div class="category-icon-box" style="background-color: #F0FFF0;">
                        <i class="fas fa-shopping-basket" style="color: #52C41A;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(str_contains(strtolower($category->name), 'perlengkapan') || str_contains(strtolower($category->name), 'mandi'))
                    <div class="category-icon-box" style="background-color: #F0F5FF;">
                        <i class="fas fa-shower" style="color: #597EF7;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(str_contains(strtolower($category->name), 'kebersihan'))
                    <div class="category-icon-box" style="background-color: #FFF1F0;">
                        <i class="fas fa-broom" style="color: #F5222D;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @else
                    <div class="category-icon-box" style="background-color: #F5F5F5;">
                        <i class="fas fa-tags" style="color: #0F52BA;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @endif

                <div class="category-name">{{ $category->name }}</div>

                <div class="product-info">
                    <i class="fas fa-box"></i>
                    <span class="product-count">{{ $category->products_count }}</span>
                    <span>Produk</span>
                </div>

                <button class="category-button">Lihat Produk</button>
            </a>
            @endforeach
        </div>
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

    <!-- Audio Player -->
    <div class="audio-player" id="audioPlayer">
        <button class="audio-toggle" id="audioToggle">
            <i class="fas fa-volume-mute" id="audioIcon"></i>
        </button>
    </div>

    <audio id="bgMusic" loop>
        <source src="{{ asset('audio/selamat-datang.mp3') }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <script>
        // ========== CAROUSEL FUNCTIONALITY ==========
        let currentBannerIndex = 0;
        const bannerTrack = document.getElementById('bannerTrack');
        const bannerSlides = bannerTrack.querySelectorAll('.banner-slide');
        const totalSlides = bannerSlides.length;
        const dotsContainer = document.getElementById('carouselDots');
        let isTransitioning = false;

        function getSlideWidth() {
            if (window.innerWidth <= 768) {
                return 280 + 32;
            }
            return 900 + 32;
        }

        bannerSlides.forEach(slide => {
            const clone = slide.cloneNode(true);
            bannerTrack.appendChild(clone);
        });

        const allSlides = bannerTrack.querySelectorAll('.banner-slide');

        for (let i = 0; i < totalSlides; i++) {
            const dot = document.createElement('div');
            dot.className = 'carousel-dot';
            if (i === 0) dot.classList.add('active');
            dot.onclick = () => goToSlide(i);
            dotsContainer.appendChild(dot);
        }

        function updateBanner(instant = false) {
            const slideWidth = getSlideWidth();
            const offset = -currentBannerIndex * slideWidth;
            
            if (instant) {
                bannerTrack.style.transition = 'none';
            } else {
                bannerTrack.style.transition = 'transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            }
            
            bannerTrack.style.transform = `translateX(${offset}px)`;
            
            allSlides.forEach((slide, index) => {
                slide.classList.remove('active-slide');
            });
            allSlides[currentBannerIndex].classList.add('active-slide');
            
            const dots = dotsContainer.querySelectorAll('.carousel-dot');
            const activeDotIndex = currentBannerIndex % totalSlides;
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === activeDotIndex);
            });
            
            document.getElementById('prevBtn').disabled = currentBannerIndex === 0;
            document.getElementById('nextBtn').disabled = false;
        }

        function moveBanner(direction) {
            if (isTransitioning) return;
            
            isTransitioning = true;
            
            if (direction === -1 && currentBannerIndex > 0) {
                currentBannerIndex--;
                updateBanner();
            } else if (direction === 1) {
                currentBannerIndex++;
                updateBanner();
                
                if (currentBannerIndex === totalSlides) {
                    setTimeout(() => {
                        currentBannerIndex = 0;
                        updateBanner(true);
                    }, 600);
                }
            }
            
            setTimeout(() => {
                isTransitioning = false;
            }, 650);
        }

        function goToSlide(index) {
            if (isTransitioning) return;
            currentBannerIndex = index;
            updateBanner();
        }

        let autoPlayInterval = setInterval(() => {
            currentBannerIndex++;
            updateBanner();
            
            if (currentBannerIndex === totalSlides) {
                setTimeout(() => {
                    currentBannerIndex = 0;
                    updateBanner(true);
                }, 600);
            }
        }, 4000);

        bannerTrack.addEventListener('mouseenter', () => {
            clearInterval(autoPlayInterval);
        });

        bannerTrack.addEventListener('mouseleave', () => {
            autoPlayInterval = setInterval(() => {
                currentBannerIndex++;
                updateBanner();
                
                if (currentBannerIndex === totalSlides) {
                    setTimeout(() => {
                        currentBannerIndex = 0;
                        updateBanner(true);
                    }, 600);
                }
            }, 4000);
        });

        let touchStartX = 0;
        let touchEndX = 0;

        bannerTrack.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });

        bannerTrack.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });

        function handleSwipe() {
            if (touchStartX - touchEndX > 50) {
                moveBanner(1);
            }
            if (touchEndX - touchStartX > 50) {
                moveBanner(-1);
            }
        }

        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(() => {
                updateBanner(true);
            }, 250);
        });

        updateBanner(true);

        // ========== IMPROVED AUDIO PLAYER FUNCTIONALITY ==========
        const bgMusic = document.getElementById('bgMusic');
        const audioToggle = document.getElementById('audioToggle');
        const audioIcon = document.getElementById('audioIcon');
        let isPlaying = false;
        let isToggling = false;

        bgMusic.volume = 0.3;

        // ✅ Fungsi untuk play musik
        function playMusic() {
            bgMusic.play().then(() => {
                isPlaying = true;
                audioToggle.classList.add('playing');
                audioToggle.classList.remove('muted');
                audioIcon.className = 'fas fa-volume-up';
            }).catch(err => {
                console.log('Play prevented:', err);
            });
        }

        // ✅ Fungsi untuk pause musik
        function pauseMusic() {
            bgMusic.pause();
            isPlaying = false;
            audioToggle.classList.remove('playing');
            audioToggle.classList.add('muted');
            audioIcon.className = 'fas fa-volume-mute';
        }

        // ✅ Cek apakah kembali dari transaksi
        const fromTransaction = sessionStorage.getItem('fromTransaction');
        const wasPlaying = sessionStorage.getItem('musicWasPlaying');

        if (fromTransaction === 'true' && wasPlaying === 'true') {
            // Auto-resume musik setelah transaksi
            console.log('🎵 Resuming music after transaction...');
            playMusic();
            sessionStorage.removeItem('fromTransaction');
            sessionStorage.removeItem('musicWasPlaying');
        } else {
            // Logic normal untuk first visit
            window.addEventListener('load', () => {
                const hasAutoPlayed = localStorage.getItem('warungAerzAutoPlayed');
                
                if (!hasAutoPlayed) {
                    playMusic();
                    localStorage.setItem('warungAerzAutoPlayed', 'true');
                } else {
                    audioIcon.className = 'fas fa-volume-mute';
                }
            });
        }

        // ✅ Toggle button dengan anti-spam
        audioToggle.addEventListener('click', (e) => {
            e.preventDefault();
            
            if (isToggling) return;
            isToggling = true;
            
            if (isPlaying) {
                pauseMusic();
            } else {
                playMusic();
            }
            
            setTimeout(() => {
                isToggling = false;
            }, 300);
        });

        // ✅ Simpan state musik sebelum navigasi
        document.querySelectorAll('a[data-save-music-state], .category-button').forEach(link => {
            link.addEventListener('click', () => {
                if (isPlaying) {
                    sessionStorage.setItem('musicWasPlaying', 'true');
                } else {
                    sessionStorage.setItem('musicWasPlaying', 'false');
                }
            });
        });

        // ✅ Handle browser back button (bfcache)
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                // Halaman di-restore dari cache
                const wasPlaying = sessionStorage.getItem('musicWasPlaying');
                if (wasPlaying === 'true' && !isPlaying) {
                    console.log('🎵 Resuming music from bfcache...');
                    playMusic();
                }
            }
        });
    </script>
</body>
</html>