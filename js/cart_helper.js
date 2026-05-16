/**
 * Cart Helper Functions
 * Common functions for add to cart functionality across product pages
 */

function addToCartWithRedirect(productId, preferencesElementId = 'preference') {
    const preferences = document.getElementById(preferencesElementId) ? 
                       document.getElementById(preferencesElementId).value : '';
    const messageDiv = document.getElementById('cart-message');
    
    if (messageDiv) {
        messageDiv.textContent = 'Adding to cart...';
        messageDiv.classList.remove('hidden');
    }
    
    fetch('api/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=1&preferences=${encodeURIComponent(preferences)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (messageDiv) {
                messageDiv.textContent = data.message;
                messageDiv.classList.remove('hidden');
                messageDiv.classList.remove('text-red-600');
                messageDiv.classList.add('text-green-600');
                setTimeout(() => {
                    messageDiv.classList.add('hidden');
                }, 3000);
            } else {
                alert(data.message);
            }
        } else {
            // If redirect is needed, redirect to login page with return URL
            if (data.redirect) {
                const currentUrl = window.location.href;
                const returnUrl = encodeURIComponent(currentUrl);
                window.location.href = 'loginpage.html?return=' + returnUrl;
            } else if (data.message && data.message.includes('login')) {
                const currentUrl = window.location.href;
                const returnUrl = encodeURIComponent(currentUrl);
                window.location.href = 'loginpage.html?return=' + returnUrl;
            } else {
                if (messageDiv) {
                    messageDiv.textContent = data.message;
                    messageDiv.classList.remove('hidden');
                    messageDiv.classList.remove('text-green-600');
                    messageDiv.classList.add('text-red-600');
                } else {
                    alert(data.message);
                }
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        if (messageDiv) {
            messageDiv.textContent = 'An error occurred. Please try again.';
            messageDiv.classList.remove('hidden');
            messageDiv.classList.remove('text-green-600');
            messageDiv.classList.add('text-red-600');
        } else {
            alert('An error occurred. Please try again.');
        }
    });
}

