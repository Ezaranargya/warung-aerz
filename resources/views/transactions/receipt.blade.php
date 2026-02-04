<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi - {{ $transaction->transaction_code }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Page setup untuk thermal paper 80mm */
        @page {
            size: 80mm auto;
            margin: 0mm;
        }

        body {
            font-family: 'Courier Prime', monospace;
            background-color: #F5F5F5;
            padding: 10px;
            margin: 0;
        }

        .receipt-container {
            width: 80mm;
            margin: 0 auto;
            background-color: #FFFFFF;
            padding: 10mm;
            border: 2px dashed #000000;
        }

        /* HEADER - Semua center aligned */
        .header {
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

        /* TRANSACTION INFO - Tetap rata kiri-kanan */
        .transaction-info {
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

        .item-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .separator {
            border-top: 1px dashed #000000;
            margin: 12px 0;
        }

        /* SUMMARY - Simetris rata kiri-kanan */
        .summary {
            font-size: 10px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            align-items: center;
        }

        .discount-row {
            color: #52C41A;
            font-weight: 700;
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

        /* FOOTER - Semua center aligned */
        .footer {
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

        .website {
            margin-top: 8px;
            font-weight: 700;
        }

        @media print {
            body {
                background-color: #FFFFFF;
                padding: 0;
                margin: 0;
            }

            .receipt-container {
                border: none;
                width: 80mm;
                padding: 5mm;
                margin: 0;
            }

            .no-print {
                display: none !important;
            }
        }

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

        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 18px;
            z-index: 9999;
        }

        .loading-content {
            text-align: center;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0F52BA;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Loading overlay -->
    <div id="loadingOverlay" class="loading-overlay no-print">
        <div class="loading-content">
            <div class="spinner"></div>
            <div>Mengirim ke printer...</div>
        </div>
    </div>

    <div class="receipt-container">
        <!-- HEADER: Logo dan info toko (center aligned) -->
        <div class="header">
            <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Logo Warung Aerz" class="store-logo">
            <div class="store-name">WARUNG AERZ</div>
            <div class="store-address">Jl. Citarip Barat</div>
            <div class="store-address">Kec. Bojongloa Kaler, Kota Bandung</div>
            <div class="store-address">Telp: (+62) 878-3444-2176</div>
        </div>

        <!-- INFO TRANSAKSI: Rata kiri-kanan -->
        <div class="transaction-info">
            <div class="info-row">
                <span>No. Transaksi:</span>
                <strong>{{ $transaction->transaction_code }}</strong>
            </div>
            <div class="info-row">
                <span>Tanggal:</span>
                <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span>Kasir:</span>
                <span>{{ $transaction->user->name }}</span>
            </div>
        </div>

        <!-- DAFTAR ITEM -->
        <div class="items-section">
            @foreach($transaction->details as $detail)
            <div class="item">
                <div class="item-name">{{ $detail->product->name }}</div>
                <div class="item-detail">
                    <span>{{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }}</span>
                    <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                </div>
            </div>
            @endforeach
        </div>

        <div class="separator"></div>

        <!-- SUMMARY: Rata kiri-kanan simetris -->
        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($transaction->details->sum('subtotal'), 0, ',', '.') }}</span>
            </div>

            @if($transaction->discount_amount > 0)
            <div class="summary-row discount-row">
                <span>Diskon ({{ $transaction->discount_percent }}%):</span>
                <span>- Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            <div class="total">
                <span>TOTAL BAYAR:</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- FOOTER: Center aligned -->
        <div class="footer">
            <div class="thank-you">TERIMA KASIH</div>
            <div class="footer-text">Barang yang sudah dibeli</div>
            <div class="footer-text">tidak dapat ditukar/dikembalikan</div>
            <div class="website">www.warungaerz.com</div>
        </div>
    </div>

    <button class="print-button no-print" onclick="printReceipt()">
        🖨️ Print Struk
    </button>

    <script>
        function printReceipt() {
            // Tampilkan loading
            document.getElementById('loadingOverlay').style.display = 'flex';
            
            // Delay sebentar untuk memastikan loading terlihat
            setTimeout(function() {
                window.print();
                
                // Sembunyikan loading setelah print dialog
                setTimeout(function() {
                    document.getElementById('loadingOverlay').style.display = 'none';
                }, 500);
            }, 100);
        }

        // Auto print saat halaman dibuka (uncomment jika ingin auto print)
        window.onload = function() {
            // Cek jika ada parameter auto_print di URL
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('auto_print') === '1') {
                printReceipt();
            }
        }

        // Event listener untuk after print
        window.addEventListener('afterprint', function() {
            document.getElementById('loadingOverlay').style.display = 'none';
            
            // Redirect kembali jika ada parameter
            const urlParams = new URLSearchParams(window.location.search);
            const redirectUrl = urlParams.get('redirect');
            if (redirectUrl) {
                setTimeout(function() {
                    window.location.href = decodeURIComponent(redirectUrl);
                }, 500);
            }
        });
    </script>
</body>
</html>