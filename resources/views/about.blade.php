<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Warung Aerz</title>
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

        .content-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 3rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
            margin-bottom: 3rem;
        }

        .text-content h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 1rem;
        }

        .text-content p {
            font-size: 0.95rem;
            line-height: 1.8;
            color: #333333;
            margin-bottom: 1.5rem;
            text-align: justify;
        }

        .logo-content {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-right: 3rem;
        }

        .logo-content img {
            max-width: 300px;
            width: 100%;
            height: auto;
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
            line-height: 1.4;
            color: #FFFFFF;
            opacity: 0.95;
            margin: 0;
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

        .footer-section ul li a:hover {
            opacity: 1;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .content-container {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .logo-content {
                order: -1;
            }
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

            .main-content {
                padding: 2rem 1rem;
            }

            .content-container {
                padding: 2rem;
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
        <div class="content-container">
            <!-- Text Content -->
            <div class="text-content">
                <h2>Tentang kita</h2>
                <p>
                    Warung aerz didirikan oleh seorang siswa Smk Angkasa 1 Margahayu yang berjurusan RPL.Dibuatnya website ini pada tahun 2026 oleh Ezar Anargya Deanry dari Indonesia.Warung ini didirikan untuk menyediakan barang-barang yang ada di warung kelontong.
                </p>

                <h2>Perjalanan kami</h2>
                <p>
                    Bermula dari seorang siswa SMK yang sedang melakukan pengerjaan Ujikom dia membuat website ini sebagai projectnya.
                </p>
            </div>

            <!-- Logo Content -->
            <div class="logo-content">
                <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz Logo">
            </div>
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