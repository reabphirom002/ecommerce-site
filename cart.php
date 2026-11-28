<?php
include 'templates/header.php';

// Security: Redirect to login page if the customer is not logged in.
if (!isset($_SESSION['customer_loggedin'])) {
    // We store the current page URL so we can redirect back after login
    $_SESSION['redirect_url'] = 'cart.php';
    header('Location: customer_login.php');
    exit();
}

// Get the logged-in customer's ID
$customer_id = $_SESSION['customer_id'];
$cart_items = [];
$total = 0;
$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';

// NEW DATABASE QUERY: Join products with cart_items for the current customer
$sql = "SELECT 
            p.id, 
            p.name_{$lang_col} as name, 
            p.price, 
            p.image, 
            ci.quantity
        FROM cart_items ci
        JOIN products p ON ci.product_id = p.id
        WHERE ci.customer_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();

// Process the results from the database
while ($item = $result->fetch_assoc()) {
    $subtotal = $item['price'] * $item['quantity'];
    $total += $subtotal;
    $item['subtotal'] = $subtotal;
    $cart_items[] = $item;
}
?>

<h3 class="mb-4"><?php echo $lang['shopping_cart']; ?></h3>
<div id="cart-container">
    <?php if (!empty($cart_items)): ?>
        <div class="table-responsive">
            <!-- The table structure is the same, but the theme is adapted for dark mode -->
            <table class="table align-middle table-dark table-hover">
                <thead>
                    <tr>
                        <th><?php echo $lang['product']; ?></th>
                        <th><?php echo $lang['price']; ?></th>
                        <th style="width: 150px;"><?php echo $lang['quantity']; ?></th>
                        <th class="text-end"><?php echo $lang['total']; ?></th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;" class="me-3">
                                    <a href="product.php?id=<?php echo $item['id']; ?>" class="text-white text-decoration-none"><?php echo htmlspecialchars($item['name']); ?></a>
                                </div>
                            </td>
                            <td>$<?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <!-- Input for updating quantity, now AJAX enabled -->
                                <input type="number" class="form-control form-control-sm quantity-input bg-dark text-white border-secondary" value="<?php echo $item['quantity']; ?>" min="1" data-id="<?php echo $item['id']; ?>">
                            </td>
                            <td class="text-end">$<?php echo number_format($item['subtotal'], 2); ?></td>
                            <td class="text-end">
                                <!-- Button for removing from cart, now AJAX enabled -->
                                <button class="btn btn-sm btn-outline-danger remove-from-cart-btn" data-id="<?php echo $item['id']; ?>"><i class="bi bi-trash-fill"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="text-end mt-4">
            <h4><?php echo $lang['grand_total']; ?>: <span class="accent-color">$<?php echo number_format($total, 2); ?></span></h4>
            <a href="checkout.php" class="btn btn-accent btn-lg mt-2"><?php echo $lang['proceed_to_checkout']; ?></a>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x-fill display-1 text-muted"></i>
            <h4 class="mt-3"><?php echo $lang['cart_is_empty']; ?></h4>
            <a href="index.php" class="btn btn-outline-light mt-3"><?php echo $lang['continue_shopping']; ?></a>
        </div>
    <?php endif; ?>
</div>

<?php include 'templates/footer.php'; ?>