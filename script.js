// ============================================
// GlobeTrek Adventures - javascript 
// Form validation and confirm popups
// ============================================

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    for (let input of inputs) {
        if (!input.value.trim()) {
            alert('Please fill all required fields');
            input.focus();
            return false;
        }
    }
    return true;
}

// Booking confirmation
function confirmBooking(packageName) {
    return confirm(`Are you sure you want to book ${packageName}?`);
}

// Cancel booking
function confirmCancel(bookingId) {
    return confirm('Are you sure you want to cancel this booking?');
}

// Delete confirmation
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete ${itemName}?`);
}

// Show success message
function showSuccess(message) {
    alert(message);
}

// Search validation
function validateSearch() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput && !searchInput.value.trim()) {
        alert('Please enter a search term');
        return false;
    }
    return true;
}

// Mobile menu toggle
function toggleMenu() {
    const nav = document.querySelector('nav div');
    if (nav) {
        nav.classList.toggle('show');
    }
}

// Date validation (cannot book past dates)
function validateDate(dateInput) {
    const selectedDate = new Date(dateInput.value);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        alert('Travel date cannot be in the past');
        dateInput.value = '';
        return false;
    }
    return true;
}

// Payment validation
function validatePayment() {
    const cardNumber = document.querySelector('input[name="card_number"]');
    const cvv = document.querySelector('input[name="cvv"]');
    
    if (cardNumber && cardNumber.value.replace(/\s/g, '').length < 16) {
        alert('Please enter valid card number');
        return false;
    }
    
    if (cvv && cvv.value.length < 3) {
        alert('Please enter valid CVV');
        return false;
    }
    
    return true;
}

// Load on page ready
document.addEventListener('DOMContentLoaded', function() {
    // Add date validation to travel date inputs
    const travelDates = document.querySelectorAll('input[type="date"]');
    travelDates.forEach(date => {
        date.addEventListener('change', function() {
            validateDate(this);
        });
    });
    
    // Add payment validation
    const paymentForm = document.querySelector('form[action*="payment"]');
    if (paymentForm) {
        paymentForm.addEventListener('submit', function(e) {
            if (!validatePayment()) {
                e.preventDefault();
            }
        });
    }
});