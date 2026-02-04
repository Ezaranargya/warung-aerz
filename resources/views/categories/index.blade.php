<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori - Warung Aerz</title>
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
            padding: 3rem 2rem;
            max-width: 1200px;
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
            margin-bottom: 2.5rem;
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

        /* Category Grid - 2x2 */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            max-width: 900px;
            margin: 0 auto 3rem;
        }

        .category-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }

        .category-image {
            width: 120px;
            height: 120px;
            object-fit: contain;
        }

        .category-icon-box {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* ✅ Product Counter Badge */
        .product-count-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #FF4D4F;
            color: #FFFFFF;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(255, 77, 79, 0.4);
            border: 3px solid #FFFFFF;
        }

        /* ✅ Product Info Text */
        .product-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #666666;
            font-size: 0.85rem;
            margin-top: -0.5rem;
        }

        .product-info i {
            font-size: 0.9rem;
            color: #0F52BA;
        }

        .product-count {
            font-weight: 600;
            color: #000000;
        }

        .category-name {
            font-size: 1rem;
            font-weight: 600;
            color: #000000;
            text-align: center;
        }

        .category-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.65rem 2rem;
            border-radius: 5px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: opacity 0.3s;
            width: 100%;
            max-width: 200px;
        }

        .category-button:hover {
            opacity: 0.9;
        }

        /* ✅ Empty Badge */
        .empty-badge {
            background-color: #D9D9D9;
            color: #666666;
        }

        /* Footer */
        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 2rem 2rem;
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
            margin-bottom: 0.75rem;
        }

        .footer-section p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #FFFFFF;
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
            transition: opacity 0.3s;
            font-size: 0.9rem;
        }

        .footer-section ul li a:hover {
            opacity: 1;
        }

        /* Responsive */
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

            .category-grid {
                grid-template-columns: 1fr;
                max-width: 100%;
            }

            .main-content {
                padding: 2rem 1rem;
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
        <!-- ✅ Back Button -->
        <a href="{{ route('dashboard') }}" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>

        <div class="page-title">
            <h1>Selamat Datang Di Warung Aerz</h1>
            <p>Silahkan untuk melihat barang yang tersedia di warung ini</p>
        </div>

        <!-- Category Grid -->
        <div class="category-grid">
            @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->id) }}" class="category-card">
                <!-- Category Image/Icon with Badge -->
                @if(strtolower($category->name) == 'makanan')
                    <div class="category-icon-box" style="background-color: #FFF5E6;">
                        <i class="fas fa-hamburger" style="font-size: 3.5rem; color: #FF6B35;"></i>
                        <!-- ✅ Product Count Badge -->
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(strtolower($category->name) == 'minuman')
                    <div class="category-icon-box" style="background-color: #E6F7FF;">
                        <i class="fas fa-coffee" style="font-size: 3.5rem; color: #1890FF;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(strtolower($category->name) == 'sembako')
                    <div class="category-icon-box" style="background-color: #F0FFF0;">
                        <i class="fas fa-shopping-basket" style="font-size: 3.5rem; color: #52C41A;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @elseif(str_contains(strtolower($category->name), 'perlengkapan'))
                    <div class="category-icon-box" style="background-color: #FFF0F6;">
                        <i class="fas fa-shower" style="font-size: 3.5rem; color: #EB2F96;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @else
                    <div class="category-icon-box" style="background-color: #F0F0F0;">
                        <i class="fas fa-tags" style="font-size: 3.5rem; color: #0F52BA;"></i>
                        <span class="product-count-badge {{ $category->products_count == 0 ? 'empty-badge' : '' }}">
                            {{ $category->products_count }}
                        </span>
                    </div>
                @endif

                <!-- Category Name -->
                <div class="category-name">{{ $category->name }}</div>

                <!-- ✅ Product Info -->
                <div class="product-info">
                    <i class="fas fa-box"></i>
                    <span class="product-count">{{ $category->products_count }}</span>
                    <span>Produk</span>
                </div>

                <!-- Button -->
                <button class="category-button">Lihat</button>
            </a>
            @endforeach
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <!-- Warung Aerz Info -->
            <div class="footer-section">
                <h3>Warung Aerz</h3>
                <p>Tempat pembelanjaan dengan harga yang ramah di kantong</p>
            </div>

            <!-- Navigation -->
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="{{ route('dashboard') }}">Home</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
            </div>

            <!-- Hubungi Kami -->
            <div class="footer-section">
                <h3>Alamat kami</h3>
                <p>Jl.Citarip barat Kec.Bojongloa kaler</p>
            </div>
        </div>
    </footer>
</body>
</html>