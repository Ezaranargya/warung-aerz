<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Transaksi - Warung Aerz</title>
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

        .welcome-message {
            background-color: #F5F5F5;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .welcome-message h2 {
            font-size: 1.1rem;
            font-weight: 500;
            color: #000000;
            line-height: 1.6;
        }

        .confirmation-card {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 3rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 2rem;
        }

        .success-icon {
            width: 120px;
            height: 120px;
            background-color: #22C55E;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 2rem;
        }

        .success-icon i {
            font-size: 4rem;
            color: #FFFFFF;
        }

        .confirmation-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 1rem;
        }

        .confirmation-message {
            font-size: 1.1rem;
            color: #666666;
            margin-bottom: 2.5rem;
            line-height: 1.6;
        }

        .button-container {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn {
            padding: 0.85rem 2.5rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.3s;
            border: none;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background-color: #0F52BA;
            color: #FFFFFF;
        }

        .btn-primary:hover {
            opacity: 0.9;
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
            .confirmation-card {
                padding: 2rem 1.5rem;
            }

            .button-container {
                flex-direction: column;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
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
        <div class="welcome-message">
            <h2>Selamat Datang Di Warung Aerz. Silahkan untuk melihat barang yang tersedia di warung ini.</h2>
        </div>

        <div class="confirmation-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            <h1 class="confirmation-title">Transaksi berhasil!</h1>
            <p class="confirmation-message">Silahkan untuk datang kembali ke Warung aerz.</p>
            <div class="button-container">
                <a href="{{ route('dashboard') }}" class="btn btn-primary" onclick="clearSessionStorage()">Kembali ke dashboard</a>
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
        // ✅ AGGRESSIVELY Clear sessionStorage saat kembali ke dashboard
        function clearSessionStorage() {
            sessionStorage.clear(); // Clear semua sessionStorage
            localStorage.clear(); // Clear semua localStorage juga (untuk jaga-jaga)
        }

        // ✅ Auto clear sessionStorage saat halaman dimuat
        window.addEventListener('DOMContentLoaded', function() {
            sessionStorage.clear();
            localStorage.clear();
            console.log('All storage cleared on confirmation page');
        });

        // ✅ Clear lagi sebelum unload
        window.addEventListener('beforeunload', function() {
            sessionStorage.clear();
            localStorage.clear();
        });
    </script>
</body>
</html>