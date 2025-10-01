// User Type Selection JavaScript
class UserTypeSelection {
    constructor() {
        this.init();
    }

    init() {
        this.initializeUserTypeSelection();
    }

    initializeUserTypeSelection() {
        const userTypeInputs = document.querySelectorAll('input[name="user_type"]');
        const paymentForm = document.getElementById('payment-form');
        const registerAccount = document.getElementById('register-account');
        const completePaymentBtn = document.getElementById('complete-payment-btn');
        
        // Set initial state for guest user (default selected)
        if (paymentForm && registerAccount && completePaymentBtn) {
            paymentForm.classList.remove('hidden');
            registerAccount.classList.add('hidden');
            completePaymentBtn.classList.remove('hidden');
        }
        
        userTypeInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.updateRadioButtonStyling();
                
                if (e.target.value === 'guest') {
                    paymentForm.classList.remove('hidden');
                    registerAccount.classList.add('hidden');
                    completePaymentBtn.classList.remove('hidden');
                } else {
                    paymentForm.classList.add('hidden');
                    registerAccount.classList.remove('hidden');
                    completePaymentBtn.classList.add('hidden');
                }
            });
        });
        
        // Initial styling
        this.updateRadioButtonStyling();
    }

    updateRadioButtonStyling() {
        const userTypeOptions = document.querySelectorAll('.user-type-option');
        userTypeOptions.forEach(option => {
            const radio = option.querySelector('input[type="radio"]');
            const radioCircle = option.querySelector('.w-6.h-6');
            const radioDot = option.querySelector('.w-3.h-3');

            if (radio.checked) {
                option.classList.add('border-blue-500', 'bg-blue-50');
                option.classList.remove('border-gray-200');
                radioCircle.classList.add('border-blue-600');
                radioCircle.classList.remove('border-gray-300');
                radioDot.classList.remove('hidden');
            } else {
                option.classList.remove('border-blue-500', 'bg-blue-50');
                option.classList.add('border-gray-200');
                radioCircle.classList.remove('border-blue-600');
                radioCircle.classList.add('border-gray-300');
                radioDot.classList.add('hidden');
            }
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.userTypeSelection = new UserTypeSelection();
});
