// Card Formatting JavaScript
class CardFormatting {
    constructor() {
        this.init();
    }

    init() {
        this.initializeCardFormatting();
    }

    initializeCardFormatting() {
        // Card number formatting
        document.addEventListener('input', (e) => {
            if (e.target.id === 'card_number') {
                this.formatCardNumber(e.target);
            }
            
            if (e.target.id === 'expiry_date') {
                this.formatExpiryDate(e.target);
            }
            
            if (e.target.id === 'cvv') {
                this.formatCVV(e.target);
            }
        });
    }

    formatCardNumber(input) {
        let value = input.value.replace(/\D/g, '');
        value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
        input.value = value;
    }

    formatExpiryDate(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2);
        }
        input.value = value;
    }

    formatCVV(input) {
        let value = input.value.replace(/\D/g, '');
        input.value = value;
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.cardFormatting = new CardFormatting();
});

// Global functions for oninput handlers
function formatCardNumber(input) {
    if (window.cardFormatting) {
        window.cardFormatting.formatCardNumber(input);
    }
}

function formatExpiryDate(input) {
    if (window.cardFormatting) {
        window.cardFormatting.formatExpiryDate(input);
    }
}

function formatCVV(input) {
    if (window.cardFormatting) {
        window.cardFormatting.formatCVV(input);
    }
}
