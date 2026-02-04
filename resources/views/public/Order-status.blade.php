<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan - {{ $orderCode }} - Warung Aerz</title>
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

        .header {
            background-color: #FFFFFF;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-bottom: 1px solid #E8E8E8;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background-color: #F5F5F5;
            border: 2px solid #E0E0E0;
            border-radius: 8px;
            overflow: hidden;
        }

        .logo-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-text {
            font-size: 2rem;
            font-weight: 700;
            color: #2563EB;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
        }

        .status-container {
            background-color: #FFFFFF;
            border-radius: 12px;
            padding: 2.5rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .order-code-section {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid #E8E8E8;
        }

        .order-code-label {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .order-code {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2563EB;
            font-family: 'Courier New', monospace;
        }

        .status-badge {
            display: inline-block;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            margin-top: 1rem;
        }

        .status-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .status-approved {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .status-rejected {
            background-color: #FEE2E2;
            color: #991B1B;
        }

        .status-completed {
            background-color: #DBEAFE;
            color: #1E40AF;
        }

        .customer-info {
            background-color: #F9FAFB;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }

        .info-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-row {
            display: flex;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            min-width: 120px;
        }

        .info-value {
            color: #000;
        }

        .products-list {
            margin-bottom: 2rem;
        }

        .product-item {
            display: flex;
            gap: 1.5rem;
            padding: 1.5rem;
            background-color: #FAFAFA;
            border-radius: 12px;
            margin-bottom: 1rem;
            border: 2px solid #E8E8E8;
            transition: all 0.3s;
        }

        .product-item:hover {
            border-color: #2563EB;
            transform: translateX(5px);
        }

        .product-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            border-radius: 8px;
            background-color: #FFF;
            padding: 0.5rem;
        }

        .product-image-placeholder {
            width: 100px;
            height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #FFF;
            border-radius: 8px;
            font-size: 3rem;
            color: #D0D0D0;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #000;
            margin-bottom: 0.5rem;
        }

        .product-qty {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2563EB;
        }

        .total-section {
            background-color: #2563EB;
            color: white;
            padding: 1.5rem;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .total-label {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .total-amount {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .status-message {
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .message-pending {
            background-color: #FEF3C7;
            color: #92400E;
        }

        .message-approved {
            background-color: #D1FAE5;
            color: #065F46;
        }

        .message-rejected {
            background-color: #FEE2E2;
            color: #991B1B;
        }

        .message-completed {
            background-color: #DBEAFE;
            color: #1E40AF;
        }

        .btn-back {
            background-color: #2563EB;
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .btn-back:hover {
            background-color: #1D4ED8;
            transform: translateY(-2px);
        }

        .footer {
            background-color: #2563EB;
            color: white;
            padding: 2rem;
            text-align: center;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .product-item {
                flex-direction: column;
                text-align: center;
            }

            .product-image,
            .product-image-placeholder {
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="/" class="logo">
            <div class="logo-icon">
                <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz">
            </div>
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <main class="main-content">
        <div class="status-container">
            <div class="order-code-section">
                <div class="order-code-label">Kode Pesanan</div>
                <div class="order-code">{{ $orderCode }}</div>
                
                <div class="status-badge status-{{ $status }}">
                    @if($status === 'pending')
                        <i class="fas fa-clock"></i> Menunggu Persetujuan
                    @elseif($status === 'approved')
                        <i class="fas fa-check-circle"></i> Disetujui
                    @elseif($status === 'rejected')
                        <i class="fas fa-times-circle"></i> Ditolak
                    @elseif($status === 'completed')
                        <i class="fas fa-check-double"></i> Selesai
                    @endif
                </div>
            </div>

            <!-- Status Message -->
            <div class="status-message message-{{ $status }}">
                @if($status === 'pending')
                    <i class="fas fa-hourglass-half" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">Pesanan Anda sedang menunggu persetujuan dari admin.</p>
                    <p style="margin-top: 0.5rem;">Mohon bersabar, kami akan segera memproses pesanan Anda.</p>
                @elseif($status === 'approved')
                    <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">Pesanan Anda telah disetujui!</p>
                    <p style="margin-top: 0.5rem;">Silakan hubungi kami untuk proses selanjutnya.</p>
                @elseif($status === 'rejected')
                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">Maaf, pesanan Anda ditolak.</p>
                    @if($orders->first()->rejection_reason)
                        <p style="margin-top: 0.5rem;">Alasan: {{ $orders->first()->rejection_reason }}</p>
                    @endif
                @elseif($status === 'completed')
                    <i class="fas fa-trophy" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                    <p style="font-size: 1.1rem; font-weight: 600;">Pesanan Anda telah selesai!</p>
                    <p style="margin-top: 0.5rem;">Terima kasih telah berbelanja di Warung Aerz.</p>
                @endif
            </div>

            <!-- Customer Info -->
            <div class="customer-info">
                <div class="info-title">
                    <i class="fas fa-user-circle"></i>
                    Informasi Pemesan
                </div>
                <div class="info-row">
                    <span class="info-label">Nama:</span>
                    <span class="info-value">{{ $orders->first()->customer_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. HP:</span>
                    <span class="info-value">{{ $orders->first()->customer_phone }}</span>
                </div>
                @if($orders->first()->customer_email)
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $orders->first()->customer_email }}</span>
                </div>
                @endif
                <div class="info-row">
                    <span class="info-label">Alamat:</span>
                    <span class="info-value">{{ $orders->first()->customer_address }}</span>
                </div>
                @if($orders->first()->notes)
                <div class="info-row">
                    <span class="info-label">Catatan:</span>
                    <span class="info-value">{{ $orders->first()->notes }}</span>
                </div>
                @endif
            </div>

            <!-- Products List -->
            <div class="products-list">
                <div class="info-title">
                    <i class="fas fa-shopping-bag"></i>
                    Produk yang Dipesan
                </div>

                @foreach($orders as $order)
                <div class="product-item">
                    @if($order->product->image)
                        <img src="{{ asset('storage/' . $order->product->image) }}" 
                             alt="{{ $order->product->name }}" 
                             class="product-image">
                    @else
                        <div class="product-image-placeholder">
                            <i class="fas fa-box"></i>
                        </div>
                    @endif

                    <div class="product-details">
                        <div class="product-name">{{ $order->product->name }}</div>
                        <div class="product-qty">
                            <i class="fas fa-boxes"></i> 
                            Jumlah: {{ $order->quantity }} pcs × Rp {{ number_format($order->price, 0, ',', '.') }}
                        </div>
                        <div class="product-price">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Total -->
            <div class="total-section">
                <span class="total-label">Total Pembayaran:</span>
                <span class="total-amount">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>

            <!-- Back Button -->
            <div style="text-align: center;">
                <a href="/" class="btn-back">
                    <i class="fas fa-home"></i>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Warung Aerz. Tempat pembelanjaan dengan harga ramah di kantong.</p>
    </footer>
</body>
</html>