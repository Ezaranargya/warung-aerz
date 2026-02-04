<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - Warung Aerz</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .logo-icon {
            background-color: #FF6B35;
            color: white;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            font-size: 1.5rem;
        }

        .logo-text {
            font-size: 1.75rem;
            font-weight: 700;
            color: #FF6B35;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #000000;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            transition: opacity 0.3s;
        }

        .back-button:hover {
            opacity: 0.7;
        }

        .cart-container {
            background-color: #FFFFFF;
            border-radius: 8px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 3rem;
        }

        .product-image-box {
            width: 100%;
            aspect-ratio: 1;
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .product-image-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .product-name {
            font-size: 1.5rem;
            font-weight: 600;
            color: #000000;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: 600;
            color: #0F52BA;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .qty-button {
            background-color: #0F52BA;
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 4px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .qty-button:hover {
            opacity: 0.8;
        }

        .qty-input {
            width: 60px;
            text-align: center;
            border: 2px solid #0F52BA;
            border-radius: 4px;
            padding: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
        }

        .btn-primary {
            background-color: #0F52BA;
            color: #FFFFFF;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 5px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: opacity 0.3s;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .cart-items-section {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #E0E0E0;
        }

        .cart-items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .cart-item-card {
            position: relative;
            background-color: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
        }

        .remove-item {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #FF0000;
            color: #FFFFFF;
            border: 2px solid #FFFFFF;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .total-section {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 1rem 1.5rem;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .footer {
            background-color: #0F52BA;
            color: #FFFFFF;
            padding: 2rem;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="/" class="logo">
            <div class="logo-icon">
                <i class="fas fa-store"></i>
            </div>
            <div class="logo-text">Warung Aerz</div>
        </a>
    </header>

    <main class="main-content">
        <a href="javascript:history.back()" class="back-button">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>

        <div class="cart-container">
            <div class="product-image-box">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <i class="fas fa-box" style="font-size: 5rem; color: #D0D0D0;"></i>
                @endif
            </div>

            <div class="product-details">
                <h3 class="product-name">{{ $product->name }}</h3>
                <p>{{ $product->description }}</p>
                <div class="product-price">Rp <span id="item-price">{{ number_format($product->price * $quantity, 0, ',', '.') }}</span></div>

                <div class="quantity-control">
                    <button class="qty-button" onclick="decreaseQty()">-</button>
                    <input type="number" id="quantity" class="qty-input" value="{{ $quantity }}" min="1" max="{{ $product->stock }}" readonly>
                    <button class="qty-button" onclick="increaseQty()">+</button>
                    <span>Stok: {{ $product->stock }}</span>
                </div>

                <button class="btn-primary" onclick="addToCart()">Tambah ke Keranjang</button>

                <div class="cart-items-section" id="cart-section" style="display: none;">
                    <div class="cart-items-grid" id="cart-items"></div>
                    <div class="total-section">
                        <span>Total</span>
                        <span id="total-amount">Rp 0</span>
                    </div>
                    <form method="POST" action="{{ route('public.cart.summary') }}" id="checkout-form">
                        @csrf
                        <input type="hidden" name="cart_data" id="cart-data">
                        <button type="submit" class="btn-primary" style="width: 100%;">Lanjutkan</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div style="max-width: 1200px; margin: 0 auto; text-align: center;">
            <p>&copy; 2025 Warung Aerz. Tempat pembelanjaan dengan harga ramah di kantong.</p>
        </div>
    </footer>

    <script>
        const productPrice = {{ $product->price }};
        const maxStock = {{ $product->stock }};
        const productId = {{ $product->id }};
        const productName = "{{ $product->name }}";
        const productImage = "{{ $product->image ? asset('storage/' . $product->image) : '' }}";
        let cartItems = JSON.parse(localStorage.getItem('publicCart') || '[]');

        function updatePrice() {
            const qty = parseInt(document.getElementById('quantity').value);
            document.getElementById('item-price').textContent = (productPrice * qty).toLocaleString('id-ID');
        }

        function increaseQty() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) < maxStock) {
                input.value = parseInt(input.value) + 1;
                updatePrice();
            }
        }

        function decreaseQty() {
            const input = document.getElementById('quantity');
            if (parseInt(input.value) > 1) {
                input.value = parseInt(input.value) - 1;
                updatePrice();
            }
        }

        function addToCart() {
            const qty = parseInt(document.getElementById('quantity').value);
            const existingIndex = cartItems.findIndex(item => item.id === productId);
            
            if (existingIndex > -1) {
                cartItems[existingIndex].quantity += qty;
            } else {
                cartItems.push({
                    id: productId,
                    name: productName,
                    price: productPrice,
                    quantity: qty,
                    image: productImage
                });
            }
            
            localStorage.setItem('publicCart', JSON.stringify(cartItems));
            renderCart();
            document.getElementById('quantity').value = 1;
            updatePrice();
        }

        function removeItem(index) {
            cartItems.splice(index, 1);
            localStorage.setItem('publicCart', JSON.stringify(cartItems));
            renderCart();
        }

        function renderCart() {
            const section = document.getElementById('cart-section');
            const container = document.getElementById('cart-items');
            
            if (cartItems.length === 0) {
                section.style.display = 'none';
                return;
            }
            
            section.style.display = 'block';
            container.innerHTML = '';
            let total = 0;
            
            cartItems.forEach((item, index) => {
                total += item.price * item.quantity;
                container.innerHTML += `
                    <div class="cart-item-card">
                        <button type="button" class="remove-item" onclick="removeItem(${index})">×</button>
                        ${item.image ? `<img src="${item.image}" style="width:60px;height:60px;object-fit:contain;">` : '<i class="fas fa-box" style="font-size:2rem;color:#ccc;"></i>'}
                        <div style="font-size:0.8rem;font-weight:600;margin:0.5rem 0;">${item.name}</div>
                        <div style="font-size:0.75rem;color:#666;">Pcs: ${item.quantity}</div>
                    </div>
                `;
            });
            
            document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('cart-data').value = JSON.stringify(cartItems);
        }

        window.addEventListener('DOMContentLoaded', renderCart);
    </script>
</body>
</html>