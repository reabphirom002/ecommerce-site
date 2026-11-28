$(document).ready(function() {

    // --- ADD TO CART (NEW VERSION WITH LOGIN CHECK) ---
    // This listener is now attached to the document to handle elements added later if needed.
    $(document).on('click', '.add-to-cart-btn', function() {
        const productId = $(this).data('id');
        const button = $(this);
        
        // Prevent multiple clicks while processing
        button.prop('disabled', true);

        $.ajax({
            url: 'cart_actions.php',
            type: 'POST',
            data: { 
                action: 'add', 
                id: productId 
            },
            dataType: 'json',
            success: function(response) {
                // THE MAIN CHANGE IS HERE
                if (response.status === 'auth_required') {
                    // If login is required, redirect the user to the login page.
                    window.location.href = response.redirect_url;
                } else if (response.status === 'success') {
                    // If successfully added, update the cart count and show visual feedback.
                    $('#cart-count-badge').text(response.cart_count);
                    
                    button.removeClass('btn-accent').addClass('btn-success');
                    button.html('<i class="bi bi-check-lg"></i> Added!');
                    
                    setTimeout(function() {
                        button.removeClass('btn-success').addClass('btn-accent');
                        button.html('<i class="bi bi-cart-plus-fill"></i> Add to Cart');
                        button.prop('disabled', false); // Re-enable the button
                    }, 1500);
                } else {
                    // Handle other potential errors from the server
                    alert(response.message || 'An unknown error occurred.');
                    button.prop('disabled', false);
                }
            },
            error: function() {
                alert("An error occurred while communicating with the server. Please try again.");
                button.prop('disabled', false); // Re-enable on error
            }
        });
    });

    // --- UPDATE QUANTITY IN CART (Needs login check too) ---
    $('#cart-container').on('change', '.quantity-input', function() {
        const productId = $(this).data('id');
        const quantity = $(this).val();

        $.ajax({
            url: 'cart_actions.php',
            type: 'POST',
            data: { 
                action: 'update', 
                id: productId, 
                qty: quantity 
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'auth_required') {
                    window.location.href = response.redirect_url;
                } else {
                    // Reload the page to update totals and counts correctly
                    location.reload();
                }
            }
        });
    });

    // --- REMOVE FROM CART (Needs login check too) ---
    $('#cart-container').on('click', '.remove-from-cart-btn', function() {
        const productId = $(this).data('id');

        $.ajax({
            url: 'cart_actions.php',
            type: 'POST',
            data: { 
                action: 'remove', 
                id: productId 
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'auth_required') {
                    window.location.href = response.redirect_url;
                } else {
                    // Reload the page to remove the item and update totals
                    location.reload();
                }
            }
        });
    });

});