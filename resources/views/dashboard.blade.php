<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Warung Aerz</title>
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

        /* ✅ TYPING ANIMATION - IMPROVED */
        @keyframes typing {
            from { 
                width: 0;
            }
            to { 
                width: 100%;
            }
        }

        @keyframes typingWithCaret {
            0% { 
                width: 0;
                border-right-color: #0F52BA;
            }
            99% { 
                border-right-color: #0F52BA;
            }
            100% { 
                width: 100%;
                border-right-color: transparent;
            }
        }

        @keyframes blink-caret {
            from, to { 
                border-color: transparent;
            }
            50% { 
                border-color: #0F52BA;
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideInFade {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ✅ Welcome Section dengan Wallet - SEJAJAR */
        .welcome-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
            gap: 2rem;
        }

        .welcome-text {
            flex: 1;
        }

        /* ✅ H1 dengan Typing Effect */
        .welcome-text h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
            overflow: hidden;
            white-space: nowrap;
            width: 0;
            display: inline-block;
            animation: typingWithCaret 2.5s steps(35, end) forwards;
        }

        /* Container untuk memastikan h1 di baris sendiri */
        .title-container {
            display: block;
            margin-bottom: 0.5rem;
        }

        /* ✅ User Info - Nama & Role TIDAK PAKAI TYPING (agar tidak terpisah) */
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            opacity: 0;
            animation: slideInFade 0.6s ease-out 2.5s forwards;
        }

        .user-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #0F52BA;
        }

        .user-role {
            display: inline-block;
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.2rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-role.super-admin {
            background: linear-gradient(135deg, #FF6B6B 0%, #C92A2A 100%);
        }

        .user-role.admin {
            background: linear-gradient(135deg, #51CF66 0%, #2F9E44 100%);
        }

        .user-role.operator {
            background: linear-gradient(135deg, #FFD43B 0%, #FAB005 100%);
        }

        /* ✅ Description dengan Typing Effect */
        .welcome-text p {
            color: #666666;
            font-size: 0.95rem;
            overflow: hidden;
            white-space: nowrap;
            width: 0;
            display: inline-block;
            animation: typingWithCaret 2s steps(50, end) 3.2s forwards;
        }

        .description-container {
            display: block;
        }

        /* ✅ Wallet Box - Sejajar dengan Welcome Text */
        .wallet-container {
            background-color: #FFFFFF;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 220px;
            border: 2px solid #E8E8E8;
        }

        .wallet-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 1.3rem;
            box-shadow: 0 2px 8px rgba(255, 165, 0, 0.3);
        }

        .wallet-info {
            flex: 1;
        }

        .wallet-label {
            font-size: 0.7rem;
            color: #666666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
            font-weight: 500;
        }

        .wallet-amount {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0F52BA;
        }

        /* Dashboard Cards Grid */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 3rem;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        .dashboard-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            border: 1px solid #E0E0E0;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }

        .card-icon {
            width: 70px;
            height: 70px;
            background-color: #FFFFFF;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #000000;
        }

        .card-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #000000;
            margin-top: 0.5rem;
        }

        .card-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 0.6rem 2rem;
            border-radius: 5px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: opacity 0.3s;
            width: 100%;
        }

        .card-button:hover {
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 2.5rem 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-section h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .footer-section p {
            font-size: 0.9rem;
            line-height: 1.6;
            color: #FFFFFF;
            opacity: 0.9;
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
            opacity: 0.9;
            transition: opacity 0.3s;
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

            /* ✅ Stack welcome dan wallet di mobile */
            .welcome-section {
                flex-direction: column;
                align-items: flex-start;
            }

            .wallet-container {
                width: 100%;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
                max-width: 100%;
            }

            .main-content {
                padding: 2rem 1rem;
            }

            /* Disable typing animation on mobile for better UX */
            .welcome-text h1,
            .welcome-text p {
                white-space: normal;
                width: auto;
                animation: fadeIn 0.8s ease-in forwards;
                border-right: none;
            }
        }

        @media (max-width: 600px) {
            .dashboard-grid {
                gap: 1rem;
            }

            .dashboard-card {
                padding: 1.5rem 1rem;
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
        <!-- ✅ Welcome Section dengan User Info & Wallet -->
        <div class="welcome-section">
            <!-- Welcome Text dengan User Info -->
            <div class="welcome-text">
                <!-- Title dengan Typing -->
                <div class="title-container">
                    <h1>Selamat Datang Di Warung Aerz</h1>
                </div>
                
                <!-- ✅ User Info - Nama & Role Badge (Slide In, Tidak Typing) -->
                <div class="user-info">
                    <span class="user-name">{{ auth()->user()->name }}</span>
                    <span class="user-role {{ str_replace('_', '-', auth()->user()->role) }}">
                        {{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}
                    </span>
                </div>
                
                <!-- Description dengan Typing -->
                <div class="description-container">
                    <p>Silahkan untuk melihat barang yang tersedia di warung ini</p>
                </div>
            </div>

            <!-- Wallet Box - Sejajar dengan Welcome Text -->
            <div class="wallet-container">
                <div class="wallet-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="wallet-info">
                    <div class="wallet-label">Saldo Anda</div>
                    <div class="wallet-amount">
                        Rp {{ number_format(auth()->user()->wallet_balance ?? 0, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Dashboard Cards Grid -->
        <div class="dashboard-grid">
            @php
                $userRole = auth()->user()->role;
            @endphp

            <!-- Card 1: Akun - Hanya untuk SUPER ADMIN -->
            @if($userRole === 'super_admin')
            <a href="{{ route('users.index') }}" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="card-title">Akun</div>
                <button class="card-button">Lihat akun</button>
            </a>
            @endif

            <!-- Card 2: Kategori - Untuk OPERATOR & SUPER ADMIN -->
            @if(in_array($userRole, ['operator', 'super_admin']))
            <a href="{{ route('categories.index') }}" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="card-title">Kategori</div>
                <button class="card-button">Lihat Kategori</button>
            </a>
            @endif

            <!-- Card 3: Kelola Pesanan - Untuk OPERATOR & SUPER ADMIN -->
            @if(in_array($userRole, ['operator', 'super_admin']))
            <a href="{{ route('orders.index') }}" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="card-title">Kelola Pesanan</div>
                <button class="card-button">Lihat Pesanan</button>
            </a>
            @endif

            <!-- Card 4: Riwayat Transaksi - Untuk ADMIN, OPERATOR & SUPER ADMIN -->
            @if(in_array($userRole, ['admin', 'operator', 'super_admin']))
            <a href="{{ route('transactions.history') }}" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-history"></i>
                </div>
                <div class="card-title">Riwayat transaksi</div>
                <button class="card-button">Lihat riwayat transaksi</button>
            </a>
            @endif

            <!-- Card 5: Barang - Untuk ADMIN & SUPER ADMIN -->
            @if(in_array($userRole, ['admin', 'super_admin']))
            <a href="{{ route('products.index') }}" class="dashboard-card">
                <div class="card-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="card-title">Barang</div>
                <button class="card-button">Kelola Barang</button>
            </a>
            @endif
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
                <h3>Alamat Kami</h3>
                <p>Jl.Citarip barat Kec.Bojongloa kaler</p>
            </div>
        </div>
    </footer>
</body>
</html>