<?php
include 'templates/header.php';

// Redirect if cart is empty or user is not logged in
if (empty($_SESSION['customer_loggedin'])) {
    header('Location: customer_login.php');
    exit();
}
$customer_id = $_SESSION['customer_id'];
$cart_check = $conn->prepare("SELECT id FROM cart_items WHERE customer_id = ? LIMIT 1");
$cart_check->bind_param("i", $customer_id);
$cart_check->execute();
if ($cart_check->get_result()->num_rows === 0) {
    header('Location: index.php');
    exit();
}

// NEW LOGIC: Save data to session and redirect to payment page
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Fetch cart items to store them in the session
    $cart_sql = "SELECT p.id, p.price, p.name_en, p.name_kh, ci.quantity FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.customer_id = ?";
    $cart_stmt = $conn->prepare($cart_sql);
    $cart_stmt->bind_param("i", $customer_id);
    $cart_stmt->execute();
    $cart_result = $cart_stmt->get_result();

    $total = 0;
    $items_to_order = [];
    while ($item = $cart_result->fetch_assoc()) {
        $item['subtotal'] = $item['price'] * $item['quantity'];
        $total += $item['subtotal'];
        $items_to_order[] = $item;
    }

    // Store all necessary data in a session variable
    $_SESSION['checkout_data'] = [
        'name' => $_POST['name'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address'],
        'items' => $items_to_order,
        'total' => $total
    ];

    header('Location: payment.php');
    exit();
}
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card bg-dark text-white border-secondary">
            <div class="card-header text-center">
                <h4><?php echo $lang['checkout']; ?></h4>
            </div>
            <div class="card-body p-4">
                <form action="checkout.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['full_name']; ?></label>
                        <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($_SESSION['customer_name']); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['phone_number']; ?></label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['shipping_address']; ?></label>
                        <textarea name="address" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="d-grid">
                        <!-- Changed button text to reflect the next step -->
                        <button type="submit" class="btn btn-accent btn-lg"><?php echo $lang['proceed_to_checkout']; ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>