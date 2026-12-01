/**
 * Sweet Delights - Cart Management System
 */

// 1. Core function to add cakes
function addToCart(name, price) {
    // Retrieve existing cart or start new one
    let cart = JSON.parse(localStorage.getItem('cakeCart')) || [];

    // Create the item object
    const item = { 
        name: name, 
        price: parseInt(price), 
        id: Date.now() 
    };
    
    // Add to array and save
    cart.push(item);
    localStorage.setItem('cakeCart', JSON.stringify(cart));
    
    // Update the number in the navigation bar immediately
    updateCartCount();

    // Show a modern confirmation
    alert("Added " + name + " to your cart!");
}

// 2. Function to update the number in the navigation bar
function updateCartCount() {
    const countElements = document.querySelectorAll('#cart-count');
    const currentCart = JSON.parse(localStorage.getItem('cakeCart')) || [];
    
    countElements.forEach(el => {
        el.innerText = currentCart.length;
    });
}

// 3. Ensure the count updates when you switch pages
document.addEventListener('DOMContentLoaded', updateCartCount);