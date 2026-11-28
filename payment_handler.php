<?php
require_once 'config.php';

// Security check: Must be logged in and have checkout data in the session
if (!isset($_SESSION['customer_loggedin']) || !isset($_SESSION['checkout_data'])) {
    // If not, redirect to the homepage to prevent direct access
    header('Location: index.php');
    exit();
}

$checkout_data = $_SESSION['checkout_data'];
$customer_id = $_SESSION['customer_id'];

// This is the simulation part.
// In a real-world scenario, you would receive a callback from the payment gateway
// and verify the payment status before proceeding.
// Here, we just assume the payment is successful and create the order.

$conn->begin_transaction();
try {
    // Insert the main order record into the 'orders' table
    $stmt = $conn->prepare("INSERT INTO orders (customer_name, customer_phone, customer_address, total_amount, customer_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssdi",
        $checkout_data['name'],
        $checkout_data['phone'],
        $checkout_data['address'],
        $checkout_data['total'],
        $customer_id
    );
    $stmt->execute();
    $order_id = $conn->insert_id; // Get the ID of the order we just created

    // Insert each item from the cart into the 'order_items' table
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    foreach ($checkout_data['items'] as $item) {
        $item_stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $item_stmt->execute();
    }

    // After successfully creating the order, clear the user's cart from the database
    $clear_cart_stmt = $conn->prepare("DELETE FROM cart_items WHERE customer_id = ?");
    $clear_cart_stmt->bind_param("i", $customer_id);
    $clear_cart_stmt->execute();

    // Clear the temporary checkout data from the session
    unset($_SESSION['checkout_data']);

    // If everything is successful, commit the changes to the database
    $conn->commit();

    // Redirect the user to the success page with the new order ID
    header('Location: order_success.php?id=' . $order_id);
    exit();
} catch (Exception $e) {
    // If any step fails, roll back all database changes
    $conn->rollback();

    // In a real application, you would log this error for debugging
    // For this simulation, we'll redirect back to the cart with an error message
    header('Location: cart.php?error=payment_failed');
    exit();
}
