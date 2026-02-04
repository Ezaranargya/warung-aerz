// Cart Handler untuk Dashboard Transaction Create
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart from session storage (temporary, will be cleared after transaction)
    let cart = {};
    let cartCount = 0;

    // Update cart display
    function updateCartDisplay() {
        const cartBadge = document.querySelector('.cart-badge');
        const cartItemsContainer = document.querySelector('.cart-items-container');
        
        if (cartBadge) {
            cartBadge.textContent = cartCount;
            cartBadge.style.display = cartCount > 0 ? 'flex' : 'none';
        }

        if (cartItemsContainer) {
            cartItemsContainer.innerHTML = '';
            
            Object.keys(cart).forEach(productId => {
                const item = cart[productId];
                const cartItemHtml = `
                    <div class="cart-item" data-product-id="${productId}">
                        <img src="${item.image || '/images/placeholder.png'}" alt="${item.name}">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-quantity">Pcs: ${item.quantity}</div>
                            <div class="cart-item-price">Rp.${formatNumber(item.price * item.quantity)}</div>
                        </div>
                        <button class="remove-item-btn" onclick="removeFromCart(${productId})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
                cartItemsContainer.innerHTML += cartItemHtml;
            });
        }
    }

    // Format number to Indonesian format
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Add to cart function
    window.addToCart = function(productId, productName, productPrice, productImage) {
        if (cart[productId]) {
            cart[productId].quantity += 1;
        } else {
            cart[productId] = {
                name: productName,
                price: productPrice,
                quantity: 1,
                image: productImage
            };
        }
        
        cartCount++;
        updateCartDisplay();
        
        // Show notification
        showNotification('Produk ditambahkan ke keranjang');
    };

    // Remove from cart function
    window.removeFromCart = function(productId) {
        if (cart[productId]) {
            cartCount -= cart[productId].quantity;
            delete cart[productId];
            updateCartDisplay();
            showNotification('Produk dihapus dari keranjang');
        }
    };

    // Show notification
    function showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #22C55E;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease-out;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }, 2000);
    }

    // Handle checkout
    window.proceedToCart = function() {
        if (cartCount === 0) {
            alert('Keranjang Anda kosong');
            return;
        }

        // Send cart to server and redirect to cart page
        fetch('{{ route("transactions.cart") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ cart: cart })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect_url;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    };

    // Clear cart when page loads (this ensures fresh start)
    window.addEventListener('load', function() {
        // Check if we're coming from a successful transaction
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('clear_cart') === '1') {
            cart = {};
            cartCount = 0;
            updateCartDisplay();
        }
    });
});

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);