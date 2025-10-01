// Cookie Management JavaScript
class CookieManagement {
    constructor() {
        this.init();
    }

    init() {
        this.initializeCookieManagement();
    }

    initializeCookieManagement() {
        const formInputs = document.querySelectorAll('input, textarea, select');
        formInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                this.saveToCookie(e.target.name, e.target.value);
            });
            
            const savedValue = this.getFromCookie(e.target.name);
            if (savedValue && e.target.value === '') {
                e.target.value = savedValue;
            }
        });
    }

    saveToCookie(name, value) {
        document.cookie = `${name}=${encodeURIComponent(value)}; path=/; max-age=86400`; // 24 hours
    }

    getFromCookie(name) {
        const cookies = document.cookie.split(';');
        for (let cookie of cookies) {
            const [cookieName, cookieValue] = cookie.split('=').map(c => c.trim());
            if (cookieName === name) {
                return decodeURIComponent(cookieValue);
            }
        }
        return null;
    }

    saveCartToCookie(cartData) {
        document.cookie = `reservation_cart=${JSON.stringify(cartData)}; path=/; max-age=86400`;
    }

    loadCartFromCookie() {
        const cartData = this.getFromCookie('reservation_cart');
        if (cartData) {
            try {
                return JSON.parse(cartData);
            } catch (e) {
                console.error('Error loading cart from cookie:', e);
                return {};
            }
        }
        return {};
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.cookieManagement = new CookieManagement();
});
