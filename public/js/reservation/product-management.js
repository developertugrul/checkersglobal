// Product Management JavaScript
class ProductManagement {
    constructor() {
        this.cart = {};
        this.init();
    }

    init() {
        this.initializeProductManagement();
        this.loadCartFromStorage();
    }

    initializeProductManagement() {
        // Category tab functionality
        const categoryTabs = document.querySelectorAll('.category-tab');
        categoryTabs.forEach(tab => {
            tab.addEventListener('click', (e) => {
                const category = e.target.dataset.category;
                this.filterProductsByCategory(category);
                this.updateCategoryTabActive(e.target);
            });
        });

        // Quantity buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('.quantity-btn-increase')) {
                const btn = e.target.closest('.quantity-btn-increase');
                const productId = btn.dataset.productId;
                this.increaseQuantity(productId);
            }

            if (e.target.closest('.quantity-btn-decrease')) {
                const btn = e.target.closest('.quantity-btn-decrease');
                const productId = btn.dataset.productId;
                this.decreaseQuantity(productId);
            }

            if (e.target.closest('.add-to-cart-btn')) {
                const btn = e.target.closest('.add-to-cart-btn');
                const productId = btn.dataset.productId;
                this.addToCart(productId);
            }
        });

        // Quantity input changes
        document.addEventListener('input', (e) => {
            if (e.target.classList.contains('quantity-input')) {
                const productId = e.target.dataset.productId;
                const quantity = parseInt(e.target.value) || 0;
                this.updateQuantity(productId, quantity);
            }
        });
    }

    filterProductsByCategory(categoryId) {
        const productCards = document.querySelectorAll('.product-card');
        productCards.forEach(card => {
            if (categoryId === 'all' || card.dataset.category === categoryId) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    }

    updateCategoryTabActive(activeTab) {
        document.querySelectorAll('.category-tab').forEach(tab => {
            tab.classList.remove('active', 'border-blue-500', 'text-blue-600');
            tab.classList.add('border-transparent', 'text-gray-500');
        });

        activeTab.classList.add('active', 'border-blue-500', 'text-blue-600');
        activeTab.classList.remove('border-transparent', 'text-gray-500');
    }

    increaseQuantity(productId) {
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        const currentValue = parseInt(input.value) || 0;
        input.value = Math.min(currentValue + 1, 99);
        this.updateQuantity(productId, input.value);
    }

    decreaseQuantity(productId) {
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        const currentValue = parseInt(input.value) || 0;
        input.value = Math.max(currentValue - 1, 0);
        this.updateQuantity(productId, input.value);
    }

    updateQuantity(productId, quantity) {
        const addToCartBtn = document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`);

        if (quantity > 0) {
            addToCartBtn.disabled = false;
            addToCartBtn.textContent = `${window.translations?.add_to_cart || 'Add to Cart'} (${quantity})`;
        } else {
            addToCartBtn.disabled = true;
            addToCartBtn.textContent = window.translations?.add_to_cart || 'Add to Cart';
        }
    }

    addToCart(productId) {
        const input = document.querySelector(`.quantity-input[data-product-id="${productId}"]`);
        const quantity = parseInt(input.value) || 0;

        if (quantity > 0) {
            const productName = document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`).dataset.productName;
            const productPrice = parseFloat(document.querySelector(`.add-to-cart-btn[data-product-id="${productId}"]`).dataset.productPrice);

            this.cart[productId] = {
                name: productName,
                quantity: quantity,
                price: productPrice,
                total: quantity * productPrice
            };

            this.updateCartDisplay();
            this.saveCartToStorage();

            // Reset quantity
            input.value = 0;
            this.updateQuantity(productId, 0);
        }
    }

    updateCartDisplay() {
        const cartItemsContainer = document.getElementById('cart-items');
        const cartTotalElement = document.getElementById('cart-total');

        if (!cartItemsContainer || !cartTotalElement) return;

        const code = (window.appCurrency && window.appCurrency.code) ? window.appCurrency.code : 'EUR';
        if (Object.keys(this.cart).length === 0) {
            cartItemsContainer.innerHTML = `<div class="text-center text-gray-500 py-4">${window.translations?.no_items_in_cart || 'No items in cart'}</div>`;
            const sym = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
            cartTotalElement.textContent = sym + '0.00 ' + code;
            return;
        }

        let cartHTML = '';
        let total = 0;

        Object.keys(this.cart).forEach(productId => {
            const item = this.cart[productId];
            total += item.total;

            const sym = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
            cartHTML += `
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <div class="flex-1">
                        <div class="font-medium text-gray-900">${item.name}</div>
                        <div class="text-sm text-gray-500">${sym}${item.price.toFixed(2)} ${code} × ${item.quantity}</div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="font-semibold text-gray-900">${sym}${item.total.toFixed(2)} ${code}</span>
                        <button type="button" class="text-red-500 hover:text-red-700" onclick="window.productManagement.removeFromCart('${productId}')">
                            <i class="fa-solid fa-trash text-sm"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        cartItemsContainer.innerHTML = cartHTML;
        const sym2 = (window.appCurrency && window.appCurrency.symbol) ? window.appCurrency.symbol : '€';
        cartTotalElement.textContent = `${sym2}${total.toFixed(2)} ${code}`;
    }

    removeFromCart(productId) {
        delete this.cart[productId];
        this.updateCartDisplay();
        this.saveCartToStorage();
    }

    saveCartToStorage() {
        sessionStorage.setItem('reservation_cart', JSON.stringify(this.cart));
    }

    loadCartFromStorage() {
        const cartData = sessionStorage.getItem('reservation_cart');
        if (cartData) {
            try {
                this.cart = JSON.parse(cartData);
            } catch (e) {
                console.error('Error loading cart from sessionStorage:', e);
                this.cart = {};
            }
        }
        this.updateCartDisplay();
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // If the main reservation form logic is active, skip legacy product handlers to avoid double-binding (+2 increments)
    if (window.reservationForm) {
        try { console.log('ReservationForm detected. Skipping ProductManagement init to prevent duplicate quantity handlers.'); } catch (e) {}
        return;
    }
    window.productManagement = new ProductManagement();
});
