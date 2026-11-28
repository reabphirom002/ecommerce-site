<?php
require_once 'config.php';

// Security check: User must be logged in for ANY cart action.
if (!isset($_SESSION['customer_loggedin'])) {
    $_SESSION['redirect_url'] = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    echo json_encode(['status' => 'auth_required', 'redirect_url' => 'customer_login.php']);
    exit();
}

$customer_id = $_SESSION['customer_id'];
$action = $_POST['action'] ?? '';
$product_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($action == 'add' && $product_id > 0) {
    // Check if item already exists in cart for this customer
    $stmt = $conn->prepare("SELECT quantity FROM cart_items WHERE customer_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Item exists, update quantity by 1
        $update_stmt = $conn->prepare("UPDATE cart_items SET quantity = quantity + 1 WHERE customer_id = ? AND product_id = ?");
        $update_stmt->bind_param("ii", $customer_id, $product_id);
        $update_stmt->execute();
    } else {
        // Item does not exist, insert new row with quantity 1
        $insert_stmt = $conn->prepare("INSERT INTO cart_items (customer_id, product_id, quantity) VALUES (?, ?, 1)");
        $insert_stmt->bind_param("ii", $customer_id, $product_id);
        $insert_stmt->execute();
    }
} else if ($action == 'remove' && $product_id > 0) {
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $customer_id, $product_id);
    $stmt->execute();
} else if ($action == 'update' && $product_id > 0) {
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 0;
    if ($qty > 0) {
        // Update to a specific quantity
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE customer_id = ? AND product_id = ?");
        $stmt->bind_param("iii", $qty, $customer_id, $product_id);
        $stmt->execute();
    } else {
        // If quantity is 0 or less, remove the item
        $delete_stmt = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ? AND product_id = ?");
        $delete_stmt->bind_param("ii", $customer_id, $product_id);
        $delete_stmt->execute();
    }
}

// After any action, recalculate the total number of items in the cart from the DB
$count_stmt = $conn->prepare("SELECT SUM(quantity) as total_items FROM cart_items WHERE customer_id = ?");
$count_stmt->bind_param("i", $customer_id);
$count_stmt->execute();
$count_result = $count_stmt->get_result()->fetch_assoc();
$cart_count = $count_result['total_items'] ?? 0;

// Return JSON response
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'cart_count' => $cart_count
]);
