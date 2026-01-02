// Address Autofill using Google Maps API
function initAutocomplete() {
    const pincode = document.getElementById('pincode');
    pincode.addEventListener('change', function() {
        if (this.value.length === 6) {
            fetchAddressDetails(this.value);
        }
    });
}

function fetchAddressDetails(pincode) {
    fetch(`https://api.postalpincode.in/pincode/${pincode}`)
        .then(response => response.json())
        .then(data => {
            if (data[0].Status === "Success") {
                const postOffice = data[0].PostOffice[0];
                document.getElementById('city').value = postOffice.District;
                document.getElementById('state').value = postOffice.State;
            }
        });
}

// Dynamic Price Calculation
function updateTotalPrice() {
    const basePrice = parseFloat(document.getElementById('basePrice').value);
    const quantity = parseInt(document.getElementById('quantity').value);
    const makingCharges = basePrice * 0.05;
    const gst = basePrice * 0.03;
    let total = (basePrice + makingCharges + gst) * quantity;

    // Apply coupon discount if any
    const discount = parseFloat(document.getElementById('discountAmount').value) || 0;
    total -= discount;

    document.getElementById('makingCharges').textContent = '₹' + makingCharges.toFixed(2);
    document.getElementById('gst').textContent = '₹' + gst.toFixed(2);
    document.getElementById('finalPrice').textContent = '₹' + total.toFixed(2);
}

// Save Address for Future
function saveAddress() {
    const addressData = {
        address: document.getElementById('address').value,
        pincode: document.getElementById('pincode').value,
        city: document.getElementById('city').value,
        state: document.getElementById('state').value
    };

    localStorage.setItem('savedAddress', JSON.stringify(addressData));
    showToast('Address saved successfully!');
}

// Load Saved Address
function loadSavedAddress() {
    const savedAddress = localStorage.getItem('savedAddress');
    if (savedAddress) {
        const addressData = JSON.parse(savedAddress);
        document.getElementById('address').value = addressData.address;
        document.getElementById('pincode').value = addressData.pincode;
        document.getElementById('city').value = addressData.city;
        document.getElementById('state').value = addressData.state;
    }
}

// Form Validation
function validateForm() {
    const form = document.getElementById('orderForm');
    let isValid = true;

    // Phone validation
    const phone = document.getElementById('mobile').value;
    if (!/^\d{10}$/.test(phone)) {
        showError('mobile', 'Please enter a valid 10-digit phone number');
        isValid = false;
    }

    // Email validation
    const email = document.getElementById('email').value;
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        showError('email', 'Please enter a valid email address');
        isValid = false;
    }

    // Pincode validation
    const pincode = document.getElementById('pincode').value;
    if (!/^\d{6}$/.test(pincode)) {
        showError('pincode', 'Please enter a valid 6-digit pincode');
        isValid = false;
    }

    return isValid;
}

// Show error message
function showError(fieldId, message) {
    const field = document.getElementById(fieldId);
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

// Toast notification
function showToast(message) {
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.textContent = message;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    loadSavedAddress();
    initAutocomplete();
});
