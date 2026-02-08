<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfirmasi Pesanan - Warung Aerz</title>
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
            background-color: #E8E8E8;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background-color: #FFFFFF;
            padding: 1rem 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo img {
            height: 50px;
            width: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            color: #0F52BA;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 900px;
            width: 100%;
            margin: 0 auto;
        }

        .summary-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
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
            transition: transform 0.3s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .item-image-container {
            width: 100%;
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 0.5rem;
        }

        .item-image {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 4px;
        }

        .item-image-placeholder {
            font-size: 3rem;
            color: #D0D0D0;
        }

        .item-name {
            font-size: 0.95rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 0.5rem;
            line-height: 1.3;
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
            font-size: 1rem;
            font-weight: 700;
            color: #0F52BA;
        }

        .total-section {
            border-top: 2px solid #E0E0E0;
            padding-top: 1.5rem;
            margin-bottom: 2rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .discount-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.1rem;
            color: #52C41A;
        }

        .discount-badge {
            background-color: #52C41A;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .grand-total {
            background-color: #0F52BA;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }

        .form-section {
            background-color: #FFFFFF;
            padding: 2rem;
            border-radius: 8px;
            margin-top: 2rem;
        }

        .form-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #000000;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-section-title i {
            color: #0F52BA;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #E0E0E0;
            border-radius: 5px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #0F52BA;
        }

        .btn-submit {
            background-color: #0F52BA;
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-submit:hover {
            background-color: #0D47A1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(15, 82, 186, 0.3);
        }

        .btn-submit:disabled {
            background-color: #ccc;
            cursor: not-allowed;
            transform: none;
        }

        .footer {
            background-color: #0F52BA;
            color: white;
            padding: 2rem;
            text-align: center;
            margin-top: auto;
        }

        .offline-badge {
            display: inline-block;
            background-color: #52C41A;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        /* ===== IMPROVED MODAL STYLES ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(5px);
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .modal-content {
            background-color: white;
            padding: 3rem 2.5rem;
            border-radius: 16px;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            animation: modalSlideIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-100px) scale(0.8);
                opacity: 0;
            }
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        .modal-icon-container {
            width: 100px;
            height: 100px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, #52C41A 0%, #73d13d 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(82, 196, 26, 0.3);
            animation: iconPop 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) 0.2s backwards;
        }

        @keyframes iconPop {
            0% {
                transform: scale(0) rotate(-180deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }

        .modal-icon {
            font-size: 3.5rem;
            color: white;
        }

        .modal-title {
            font-size: 2rem;
            font-weight: 700;
            color: #000;
            margin-bottom: 1rem;
            animation: slideUp 0.5s ease-out 0.3s backwards;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-message {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 0.5rem;
            line-height: 1.6;
            animation: slideUp 0.5s ease-out 0.4s backwards;
        }

        .order-number {
            font-size: 0.95rem;
            color: #0F52BA;
            font-weight: 600;
            margin-bottom: 2rem;
            padding: 0.75rem 1.5rem;
            background-color: #F0F5FF;
            border-radius: 8px;
            display: inline-block;
            animation: slideUp 0.5s ease-out 0.5s backwards;
        }

        .modal-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            animation: slideUp 0.5s ease-out 0.6s backwards;
        }

        .modal-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            background-color: #0F52BA;
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s;
            box-shadow: 0 4px 12px rgba(15, 82, 186, 0.2);
        }

        .modal-link:hover {
            background-color: #0D47A1;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(15, 82, 186, 0.3);
        }

        .modal-link-secondary {
            background-color: transparent;
            color: #0F52BA;
            border: 2px solid #0F52BA;
            box-shadow: none;
        }

        .modal-link-secondary:hover {
            background-color: #F0F5FF;
            transform: translateY(-2px);
            box-shadow: none;
        }

        /* Confetti animation */
        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #52C41A;
            opacity: 0;
            animation: confettiFall 3s ease-out forwards;
        }

        @keyframes confettiFall {
            0% {
                opacity: 1;
                transform: translateY(0) rotate(0deg);
            }
            100% {
                opacity: 0;
                transform: translateY(400px) rotate(720deg);
            }
        }

        @media (max-width: 768px) {
            .items-grid {
                grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
                gap: 1rem;
            }

            .summary-container {
                padding: 1.5rem;
            }

            .form-section {
                padding: 1.5rem;
            }

            .modal-content {
                padding: 2.5rem 2rem;
            }

            .modal-icon-container {
                width: 80px;
                height: 80px;
            }

            .modal-icon {
                font-size: 2.5rem;
            }

            .modal-title {
                font-size: 1.6rem;
            }

            .modal-message {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="/" class="logo">
            <img src="{{ asset('images/warung-aerz.jpeg') }}" alt="Warung Aerz Logo">
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <main class="main-content">
        <div class="summary-container">
            <div style="text-align: center;">
                <span class="offline-badge">
                    <i class="fas fa-store"></i> Pesanan Offline
                </span>
            </div>
            
            <h2 class="section-title">Konfirmasi Pesanan</h2>

            <!-- Product Grid -->
            <div class="items-grid">
                @foreach($cartItems as $item)
                <div class="item-card">
                    <div class="item-image-container">
                        @if(isset($item['image']) && $item['image'])
                            <img src="{{ $item['image'] }}" 
                                 alt="{{ $item['name'] }}" 
                                 class="item-image"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="fas fa-box item-image-placeholder" style="display: none;"></i>
                        @else
                            <i class="fas fa-box item-image-placeholder"></i>
                        @endif
                    </div>

                    <div class="item-name">{{ html_entity_decode($item['name'], ENT_QUOTES, 'UTF-8') }}</div>
                    <div class="item-quantity">{{ $item['quantity'] }} pcs</div>
                    <div class="item-price">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</div>
                </div>
                @endforeach
            </div>

            <!-- Total Section -->
            <div class="total-section">
                <div class="total-row">
                    <span>Total Item:</span>
                    <strong>{{ $totalQuantity }} pcs</strong>
                </div>
                <div class="total-row">
                    <span>Subtotal:</span>
                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                </div>
                
                @if($discount > 0)
                <div class="discount-row">
                    <span>
                        <i class="fas fa-gift"></i> Diskon ({{ $discountPercentage }}%)
                        <span class="discount-badge">Hemat!</span>
                    </span>
                    <strong>- Rp {{ number_format($discount, 0, ',', '.') }}</strong>
                </div>
                @endif
            </div>

            <div class="grand-total">
                <span>Total Pembayaran:</span>
                <span>Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
            </div>

            <!-- Simple Form: Nama + Catatan Only -->
            <div class="form-section">
                <h3 class="form-section-title">
                    <i class="fas fa-user-circle"></i>
                    Data Pelanggan
                </h3>

                <form method="POST" action="{{ route('public.cart.order') }}" id="orderForm">
                    @csrf
                    <input type="hidden" name="cart_data" value="{{ json_encode($cartItems) }}">
                    <input type="hidden" name="order_type" value="offline">

                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nama Pelanggan *</label>
                        <input type="text" name="customer_name" id="customer_name" required placeholder="Masukkan nama pelanggan" autofocus>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-sticky-note"></i> Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Catatan tambahan untuk pesanan"></textarea>
                    </div>

                    <button type="submit" class="btn-submit" id="submitBtn">
                        <i class="fas fa-check-circle"></i> 
                        Konfirmasi Pesanan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- ✅ IMPROVED SUCCESS MODAL -->
    <div class="modal-overlay" id="successModal">
        <div class="modal-content">
            <div class="modal-icon-container">
                <i class="fas fa-check modal-icon"></i>
            </div>
            
            <h2 class="modal-title">Pesanan Berhasil! 🎉</h2>
            
            <p class="modal-message">
                Terima kasih! Pesanan Anda telah berhasil dibuat dan sedang menunggu konfirmasi.
            </p>
            
            <div class="order-number" id="orderNumberDisplay"></div>
            
            <div class="modal-buttons">
                <a href="/" class="modal-link" id="backToHomeBtn">
                    <i class="fas fa-home"></i> 
                    Kembali ke Beranda
                </a>
                <a href="/orders" class="modal-link modal-link-secondary">
                    <i class="fas fa-receipt"></i> 
                    Lihat Pesanan Saya
                </a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2025 Warung Aerz. Tempat pembelanjaan dengan harga ramah di kantong.</p>
    </footer>

    <script>
    // ✅ Debug: Cek cart saat halaman load
    console.log('Cart saat load:', sessionStorage.getItem('cartItems'));

    // ✅ Fungsi untuk create confetti effect
    function createConfetti() {
        const colors = ['#52C41A', '#FFD700', '#0F52BA', '#FF6B35', '#1890FF'];
        const modalContent = document.querySelector('.modal-content');
        
        for (let i = 0; i < 30; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + '%';
                confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDelay = Math.random() * 0.5 + 's';
                modalContent.appendChild(confetti);
                
                setTimeout(() => confetti.remove(), 3000);
            }, i * 50);
        }
    }

    // ✅ Handle form submission
    document.getElementById('orderForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const customerName = document.getElementById('customer_name').value.trim();
        
        if (!customerName) {
            alert('Nama pelanggan harus diisi!');
            return;
        }

        // Disable submit button to prevent double submission
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        // Submit form using fetch
        const formData = new FormData(this);

        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // ✅ Display order number if available
                if (data.order_number) {
                    document.getElementById('orderNumberDisplay').textContent = 
                        'Nomor Pesanan: ' + data.order_number;
                }
                
                // ✅ CLEAR CART dari sessionStorage
                sessionStorage.removeItem('cartItems');
                console.log('✅ Cart cleared:', sessionStorage.getItem('cartItems'));
                
                // ✅ Show success modal with confetti
                document.getElementById('successModal').classList.add('active');
                createConfetti();
                
                // ✅ Play success sound (optional)
                try {
                    const successSound = new Audio('/audio/success-sound.mp3');
                    successSound.volume = 0.3;
                    successSound.play().catch(e => console.log('Audio play prevented'));
                } catch (e) {
                    console.log('Success sound not available');
                }
            } else {
                throw new Error(data.message || 'Terjadi kesalahan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Konfirmasi Pesanan';
        });
    });

    // ✅ IMPROVED: Handle "Kembali ke Beranda" button dengan auto-resume musik
    document.getElementById('backToHomeBtn').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Clear cart
        sessionStorage.removeItem('cartItems');
        console.log('✅ Cart cleared (button click):', sessionStorage.getItem('cartItems'));
        
        // ✅ SET FLAG untuk auto-resume musik di homepage
        sessionStorage.setItem('fromTransaction', 'true');
        sessionStorage.setItem('musicWasPlaying', 'true');
        
        console.log('🎵 Music will auto-resume on homepage');
        
        // Redirect to home
        window.location.href = '/';
    });

    // ✅ Handle "Lihat Pesanan Saya" button
    document.querySelector('.modal-link-secondary').addEventListener('click', function(e) {
        e.preventDefault();
        
        // Clear cart
        sessionStorage.removeItem('cartItems');
        console.log('✅ Cart cleared (orders click):', sessionStorage.getItem('cartItems'));
        
        // ✅ SET FLAG untuk auto-resume musik (karena mungkin kembali ke home dari halaman orders)
        sessionStorage.setItem('fromTransaction', 'true');
        sessionStorage.setItem('musicWasPlaying', 'true');
        
        // Redirect to orders page
        window.location.href = '/orders';
    });

    // ✅ Close modal when clicking outside
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) {
            sessionStorage.removeItem('cartItems');
            console.log('✅ Cart cleared (modal click):', sessionStorage.getItem('cartItems'));
            
            // ✅ SET FLAG untuk auto-resume musik
            sessionStorage.setItem('fromTransaction', 'true');
            sessionStorage.setItem('musicWasPlaying', 'true');
            
            window.location.href = '/';
        }
    });

    // ✅ Handle ESC key to close modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && document.getElementById('successModal').classList.contains('active')) {
            sessionStorage.removeItem('cartItems');
            sessionStorage.setItem('fromTransaction', 'true');
            sessionStorage.setItem('musicWasPlaying', 'true');
            window.location.href = '/';
        }
    });

    // ✅ Prevent accidental page leave during form submission
    let formSubmitting = false;
    
    document.getElementById('orderForm').addEventListener('submit', function() {
        formSubmitting = true;
    });

    window.addEventListener('beforeunload', function(e) {
        if (!formSubmitting && document.getElementById('orderForm').querySelector('input[name="customer_name"]').value.trim()) {
            e.preventDefault();
            e.returnValue = '';
            return 'Anda memiliki data yang belum tersimpan. Yakin ingin meninggalkan halaman?';
        }
    });
</script>
</body>
</html>