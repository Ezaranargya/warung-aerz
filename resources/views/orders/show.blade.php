<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - {{ $firstOrder->order_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FAFAFA;
            min-height: 100vh;
        }

        .header-nav {
            background-color: #0F52BA;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .header-nav .navbar-brand {
            color: #FFFFFF;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .header-nav .nav-link {
            color: #FFFFFF !important;
            font-weight: 500;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #000000;
            margin: 0;
        }

        /* ===== RECEIPT STYLES ===== */
        .receipt-wrapper {
            max-width: 900px;
            margin: 0 auto 30px;
        }

        .receipt-container {
            width: 80mm;
            margin: 0 auto;
            background-color: #FFFFFF;
            padding: 10mm;
            border: 2px dashed #000000;
            font-family: 'Courier Prime', monospace;
        }

        /* HEADER - Center aligned */
        .receipt-header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #000000;
            padding-bottom: 10px;
        }

        .store-logo {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin: 0 auto 8px;
            display: block;
        }

        .store-name {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .store-address {
            font-size: 10px;
            margin-bottom: 2px;
            line-height: 1.3;
        }

        /* ORDER INFO */
        .order-info {
            margin-bottom: 15px;
            font-size: 10px;
            border-bottom: 1px dashed #000000;
            padding-bottom: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        /* ITEMS SECTION */
        .items-section {
            margin-bottom: 12px;
        }

        .item {
            margin-bottom: 10px;
            font-size: 10px;
        }

        .item-name {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .item-category {
            font-size: 9px;
            color: #666666;
            margin-bottom: 2px;
        }

        .item-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .separator {
            border-top: 1px dashed #000000;
            margin: 12px 0;
        }

        /* SUMMARY */
        .summary {
            font-size: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            align-items: center;
        }

        .total {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 2px solid #000000;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* CUSTOMER INFO */
        .customer-info {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px dashed #000000;
            font-size: 10px;
        }

        .customer-title {
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
        }

        /* STATUS SECTION */
        .status-section {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px solid #000000;
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 11px;
            margin: 5px 0;
        }

        .status-pending {
            background-color: #FFC107;
            color: #000000;
        }

        .status-approved {
            background-color: #0F52BA;
            color: #FFFFFF;
        }

        .status-rejected {
            background-color: #DC3545;
            color: #FFFFFF;
        }

        .status-completed {
            background-color: #52C41A;
            color: #FFFFFF;
        }

        .rejection-reason {
            background-color: #FFE5E5;
            border: 1px solid #DC3545;
            padding: 8px;
            margin-top: 10px;
            font-size: 9px;
            text-align: left;
        }

        /* FOOTER */
        .receipt-footer {
            margin-top: 15px;
            text-align: center;
            font-size: 9px;
            border-top: 2px solid #000000;
            padding-top: 10px;
        }

        .thank-you {
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 12px;
        }

        .footer-text {
            margin-bottom: 2px;
            line-height: 1.3;
        }

        /* ACTION BUTTONS */
        .action-buttons {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            min-width: 150px;
        }

        /* PRINT BUTTON */
        .print-button {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 700;
            cursor: pointer;
            margin: 15px auto;
            display: block;
            font-size: 13px;
        }

        .print-button:hover {
            background-color: #0D47A1;
        }

        /* BACK BUTTON */
        .back-button-container {
            max-width: 900px;
            margin: 0 auto 20px;
        }

        @media print {
            body {
                background-color: #FFFFFF;
                padding: 0;
            }

            .header-nav,
            .page-header,
            .back-button-container,
            .action-buttons,
            .print-button,
            .no-print {
                display: none !important;
            }

            .receipt-container {
                border: none;
                width: 80mm;
                padding: 5mm;
                margin: 0;
            }

            .receipt-wrapper {
                margin: 0;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Header Navigation -->
    <nav class="header-nav navbar navbar-expand-lg no-print">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Warung Aerz</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.index') }}">Kelola Pesanan</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <a class="nav-link" href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Back Button -->
    <div class="back-button-container no-print">
        <a href="{{ route('orders.index') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesanan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" style="max-width: 900px; margin: 0 auto 20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show no-print" style="max-width: 900px; margin: 0 auto 20px;">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- RECEIPT CONTAINER -->
    <div class="receipt-wrapper">
        <div class="receipt-container">
            <!-- HEADER: Logo dan info toko -->
            <div class="receipt-header">
                <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Logo Warung Aerz" class="store-logo">
                <div class="store-name">WARUNG AERZ</div>
                <div class="store-address">Jl. Citarip Barat</div>
                <div class="store-address">Kec. Bojongloa Kaler, Kota Bandung</div>
                <div class="store-address">Telp: (+62) 878-3444-2176</div>
            </div>

            <!-- INFO PESANAN -->
            <div class="order-info">
                <div class="info-row">
                    <span>Kode Pesanan:</span>
                    <strong>{{ $firstOrder->order_code }}</strong>
                </div>
                <div class="info-row">
                    <span>Tipe:</span>
                    <span>{{ $firstOrder->order_type == 'online' ? 'Online' : 'Offline' }}</span>
                </div>
                <div class="info-row">
                    <span>Tanggal Pesan:</span>
                    <span>{{ $firstOrder->created_at->format('d/m/Y H:i') }}</span>
                </div>
                @if($firstOrder->approved_at)
                <div class="info-row">
                    <span>Tanggal Diproses:</span>
                    <span>{{ $firstOrder->approved_at->format('d/m/Y H:i') }}</span>
                </div>
                @endif
                @if($firstOrder->approver)
                <div class="info-row">
                    <span>Diproses Oleh:</span>
                    <span>{{ $firstOrder->approver->name }}</span>
                </div>
                @endif
            </div>

            <!-- DAFTAR PRODUK -->
            <div class="items-section">
                @foreach($orders as $order)
                <div class="item">
                    <div class="item-name">{{ $order->product->name }}</div>
                    <div class="item-category">{{ $order->product->category->name }}</div>
                    <div class="item-detail">
                        <span>{{ $order->quantity }} x Rp {{ number_format($order->price, 0, ',', '.') }}</span>
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="separator"></div>

            <!-- SUMMARY -->
            <div class="summary">
                <div class="summary-row">
                    <span>Total Item:</span>
                    <span>{{ $totalQuantity }} pcs</span>
                </div>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                @if($discount > 0)
                <div class="summary-row" style="color: #52C41A; font-weight: 700;">
                    <span>Diskon ({{ $discountPercentage }}%):</span>
                    <span>- Rp {{ number_format($discount, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="total">
                    <span>TOTAL BAYAR:</span>
                    <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- CUSTOMER INFO -->
            <div class="customer-info">
                <div class="customer-title">DATA PELANGGAN</div>
                <div class="info-row">
                    <span>Nama:</span>
                    <span>{{ $firstOrder->customer_name }}</span>
                </div>
                @if($firstOrder->customer_phone)
                <div class="info-row">
                    <span>No. HP:</span>
                    <span>{{ $firstOrder->customer_phone }}</span>
                </div>
                @endif
                @if($firstOrder->customer_email)
                <div class="info-row">
                    <span>Email:</span>
                    <span>{{ $firstOrder->customer_email }}</span>
                </div>
                @endif
                @if($firstOrder->customer_address)
                <div class="info-row">
                    <span>Alamat:</span>
                    <span>{{ $firstOrder->customer_address }}</span>
                </div>
                @endif
                @if($firstOrder->notes)
                <div class="separator"></div>
                <div style="font-size: 9px;">
                    <strong>Catatan:</strong><br>
                    {{ $firstOrder->notes }}
                </div>
                @endif
            </div>

            <!-- FOOTER -->
            <div class="receipt-footer">
                <div class="thank-you">TERIMA KASIH</div>
                <div class="footer-text">Pesanan Anda sangat berarti</div>
                <div class="footer-text">bagi kami</div>
                <div class="footer-text" style="margin-top: 8px; font-weight: 700;">www.warungaerz.com</div>
            </div>
        </div>

        <!-- ACTION BUTTONS (Hanya muncul di layar, tidak di print) -->
        <div class="action-buttons no-print">
            @if($firstOrder->status == 'pending')
                <form action="{{ route('orders.approve', $firstOrder->order_code) }}" 
                      method="POST" 
                      style="display: inline-block;"
                      onsubmit="return confirm('Setujui pesanan ini?')">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> Setujui Pesanan
                    </button>
                </form>

                <button type="button" 
                        class="btn btn-danger" 
                        data-bs-toggle="modal" 
                        data-bs-target="#rejectModal">
                    <i class="fas fa-times"></i> Tolak Pesanan
                </button>
            @endif

            @if($firstOrder->status == 'approved')
                <form action="{{ route('orders.complete', $firstOrder->order_code) }}" 
                      method="POST"
                      style="display: inline-block;"
                      onsubmit="return confirm('Tandai pesanan sebagai selesai?')">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check-double"></i> Tandai Selesai
                    </button>
                </form>
            @endif
        </div>

        <!-- PRINT BUTTON -->
        <button class="print-button no-print" onclick="printReceipt()">
            🖨️ Print Detail Pesanan
        </button>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('orders.reject', $firstOrder->order_code) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Alasan Penolakan *</label>
                            <textarea name="rejection_reason" 
                                      class="form-control" 
                                      rows="4" 
                                      required
                                      placeholder="Masukkan alasan penolakan pesanan..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Tolak Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ✅ FUNGSI PRINT LANGSUNG
        function printReceipt() {
            window.print();
        }
        
        // ✅ AUTO PRINT SAAT HALAMAN DIBUKA (UNCOMMENT JIKA INGIN AUTO PRINT)
        // window.onload = function() { 
        //     setTimeout(() => {
        //         printReceipt();
        //     }, 500);
        // }
    </script>
</body>
</html>