<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Total Barang - Warung Aerz</title>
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
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
        }

        .summary-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 2rem;
            text-align: center;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .item-card {
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .item-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            margin: 0 auto 1rem;
            display: block;
        }

        .item-image-placeholder {
            font-size: 3rem;
            color: #D0D0D0;
            margin-bottom: 1rem;
        }

        .item-name {
            font-size: 0.95rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
        }

        .item-quantity {
            display: inline-block;
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .item-price {
            font-size: 0.9rem;
            color: #666666;
            font-weight: 500;
        }

        .total-section {
            border-top: 2px solid #E0E0E0;
            padding-top: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .total-label {
            font-size: 1rem;
            color: #666666;
        }

        .total-value {
            font-size: 1rem;
            font-weight: 600;
            color: #000000;
        }

        .grand-total {
            background-color: #F5F5F5;
            padding: 1rem 1.5rem;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .grand-total-label {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000000;
        }

        .grand-total-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0F52BA;
        }

        .info-box {
            background-color: #E8F5E9;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .info-box i {
            color: #4CAF50;
            font-size: 1.5rem;
        }

        .info-text {
            font-size: 0.95rem;
            color: #2E7D32;
            line-height: 1.5;
        }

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
            width: 100%;
        }

        .checkout-button:hover {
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

        @media (max-width: 768px) {
            .items-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 1rem;
            }

            .summary-container {
                padding: 1.5rem;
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
        <div class="summary-container">
            <h2 class="section-title">Total Barang Yang Dipilih</h2>

            <div class="items-grid">
                @foreach($cartItems as $item)
                    <div class="item-card">
                        @if(isset($item['image']) && $item['image'])
                            <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="item-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="fas fa-box item-image-placeholder" style="display: none;"></i>
                        @else
                            <i class="fas fa-box item-image-placeholder"></i>
                        @endif
                        <div class="item-name">{{ $item['name'] }}</div>
                        <div class="item-quantity">{{ $item['quantity'] }} pcs</div>
                        <div class="item-price">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            <div class="total-section">
                <div class="total-row">
                    <span class="total-label">Total Item:</span>
                    <span class="total-value">{{ $totalQuantity }} pcs</span>
                </div>
                <div class="total-row">
                    <span class="total-label">Subtotal:</span>
                    <span class="total-value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
            </div>

            @if($discountPercent > 0)
            <div class="info-box">
                <i class="fas fa-gift"></i>
                <div class="info-text">
                    <strong>Selamat!</strong> Anda berpotensi mendapat diskon <strong>{{ $discountPercent }}%</strong> 
                    karena membeli {{ $totalQuantity }} pcs. Lanjutkan ke keranjang untuk melihat total akhir.
                </div>
            </div>
            @endif

            <div class="grand-total">
                <span class="grand-total-label">Estimasi Total:</span>
                <span class="grand-total-value">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>

            <!-- FORM KE HALAMAN KERANJANG FINAL (summary.blade.php yang ada diskon) -->
            <form method="GET" action="{{ route('transactions.summary') }}">
                @foreach($cartItems as $item)
                    <input type="hidden" name="items[]" value="{{ json_encode($item) }}">
                @endforeach
                <button type="submit" class="checkout-button" onclick="goToCheckout(event)">
                    Lanjut ke Keranjang
                </button>
            </form>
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
                <p>Jl.Citarip barat Kec.Bojongloa kaler</p>
            </div>
        </div>
    </footer>

    <script>
        // Redirect langsung ke halaman summary (yang ada diskon badge)
        function goToCheckout(e) {
            e.preventDefault();
            
            // Data cart dari server
            const cartData = @json($cartItems);
            
            // Buat form dan submit ke route summary
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("transactions.summary") }}';
            
            // CSRF Token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Cart Data
            const cartInput = document.createElement('input');
            cartInput.type = 'hidden';
            cartInput.name = 'cart_data';
            cartInput.value = JSON.stringify(cartData);
            form.appendChild(cartInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>