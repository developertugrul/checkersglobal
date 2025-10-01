// Form Validation JavaScript
class FormValidation {
    constructor() {
        this.init();
    }

    init() {
        this.initializeFormValidation();
    }

    initializeFormValidation() {
        // Main form validation
        this.setupMainFormValidation();
        
        // Step validation
        this.setupStepValidation();
    }

    setupMainFormValidation() {
        const continueBtn = document.querySelector('[data-modal-target="reservation-modal"]');
        if (!continueBtn) return;

        const requiredInputs = [
            { id: 'from-input', name: 'from' },
            { id: 'to-input', name: 'to' },
            { id: 'datepicker-format', name: 'date' },
            { id: 'passenger-input', name: 'passengers' }
        ];

        // Initial check
        this.validateMainForm(continueBtn, requiredInputs);

        // Add event listeners
        requiredInputs.forEach(input => {
            const element = document.getElementById(input.id);
            if (element) {
                element.addEventListener('input', () => {
                    this.validateMainForm(continueBtn, requiredInputs);
                });
                element.addEventListener('change', () => {
                    this.validateMainForm(continueBtn, requiredInputs);
                });
            }
        });
    }

    validateMainForm(continueBtn, requiredInputs) {
        let isValid = true;
        const errors = [];

        requiredInputs.forEach(input => {
            const element = document.getElementById(input.id);
            if (!element) return;

            const value = element.value.trim();
            
            if (!value) {
                isValid = false;
                errors.push(`${input.name} is required`);
                this.showInputError(element, `${input.name} is required`);
            } else {
                this.clearInputError(element);
                
                // Specific validation
                if (input.id === 'passenger-input') {
                    const passengerCount = parseInt(value);
                    if (isNaN(passengerCount) || passengerCount < 1 || passengerCount > 50) {
                        isValid = false;
                        errors.push('Passenger count must be between 1 and 50');
                        this.showInputError(element, 'Passenger count must be between 1 and 50');
                    }
                }
                
                if (input.id === 'datepicker-format') {
                    const selectedDate = new Date(value.split('-').reverse().join('-'));
                    const today = new Date();
                    today.setHours(0, 0, 0, 0);
                    
                    if (selectedDate < today) {
                        isValid = false;
                        errors.push('Date cannot be in the past');
                        this.showInputError(element, 'Date cannot be in the past');
                    }
                }
            }
        });

        // Update button state
        if (isValid) {
            continueBtn.disabled = false;
            continueBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            continueBtn.classList.add('hover:bg-blue-700');
        } else {
            continueBtn.disabled = true;
            continueBtn.classList.add('opacity-50', 'cursor-not-allowed');
            continueBtn.classList.remove('hover:bg-blue-700');
        }

        return isValid;
    }

    setupStepValidation() {
        // Step 2 validation
        this.setupStep2Validation();
        
        // Step 3 validation
        this.setupStep3Validation();
    }

    setupStep2Validation() {
        const step2ContinueBtn = document.querySelector('[onclick="showStep(3)"]');
        if (!step2ContinueBtn) return;

        const requiredInputs = [
            { id: 'pickup_location', name: 'Pickup location' },
            { id: 'destination_address', name: 'Destination address' },
            { id: 'default-datepicker', name: 'Transfer date' },
            { id: 'time', name: 'Transfer time' },
            { id: 'passenger_name', name: 'Passenger name' },
            { id: 'passenger_email', name: 'Passenger email' },
            { id: 'passenger_phone', name: 'Passenger phone' }
        ];

        // Add event listeners
        requiredInputs.forEach(input => {
            const element = document.getElementById(input.id);
            if (element) {
                element.addEventListener('input', () => {
                    this.validateStep2(step2ContinueBtn, requiredInputs);
                });
                element.addEventListener('change', () => {
                    this.validateStep2(step2ContinueBtn, requiredInputs);
                });
            }
        });

        // Initial validation
        this.validateStep2(step2ContinueBtn, requiredInputs);
    }

    validateStep2(continueBtn, requiredInputs) {
        let isValid = true;

        requiredInputs.forEach(input => {
            const element = document.getElementById(input.id);
            if (!element) return;

            const value = element.value.trim();
            
            if (!value) {
                isValid = false;
                this.showInputError(element, `${input.name} is required`);
            } else {
                this.clearInputError(element);
                
                // Email validation
                if (input.id === 'passenger_email') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        isValid = false;
                        this.showInputError(element, 'Please enter a valid email address');
                    }
                }
                
                // Phone validation
                if (input.id === 'passenger_phone') {
                    const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
                    if (!phoneRegex.test(value.replace(/\s/g, ''))) {
                        isValid = false;
                        this.showInputError(element, 'Please enter a valid phone number');
                    }
                }
            }
        });

        // Update button state
        if (isValid) {
            continueBtn.disabled = false;
            continueBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        } else {
            continueBtn.disabled = true;
            continueBtn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        return isValid;
    }

    setupStep3Validation() {
        // Step 3 doesn't need validation as it's just a summary
        // But we can add validation for any editable fields if needed
    }

    showInputError(element, message) {
        // Remove existing error
        this.clearInputError(element);
        
        // Add error styling
        element.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        
        // Create error message
        const errorDiv = document.createElement('div');
        errorDiv.className = 'text-red-500 text-sm mt-1';
        errorDiv.textContent = message;
        errorDiv.id = `${element.id}-error`;
        
        // Insert after the input
        element.parentNode.insertBefore(errorDiv, element.nextSibling);
    }

    clearInputError(element) {
        // Remove error styling
        element.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
        
        // Remove error message
        const errorDiv = document.getElementById(`${element.id}-error`);
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    // Global validation function for step navigation
    validateStepBeforeContinue(currentStep, nextStep) {
        switch (currentStep) {
            case 1:
                return this.validateMainForm();
            case 1.5:
                return true; // Products step is optional
            case 2:
                return this.validateStep2();
            case 3:
                return true; // Summary step
            default:
                return true;
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.formValidation = new FormValidation();
});

// Global function for step validation
function validateStepBeforeContinue(currentStep, nextStep) {
    if (window.formValidation) {
        return window.formValidation.validateStepBeforeContinue(currentStep, nextStep);
    }
    return true;
}
