<?php
// admin/ajax_admin_handler.php
require_once __DIR__ . '/../config.php';
require_admin_login(); // Security Check

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$current_user_id = $_SESSION['admin_id'];

if ($action === 'update_order_status') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $new_status = $_POST['status'] ?? '';
    
    // List of allowed statuses to prevent invalid data
    $allowed_statuses = ['Pending', 'Processing', 'Shipped', 'Completed', 'Cancelled'];

    if ($order_id > 0 && in_array($new_status, $allowed_statuses)) {
        // IMPORTANT: We must verify that this order belongs to this admin before updating
        $verify_sql = "SELECT DISTINCT o.id 
                       FROM orders o
                       JOIN order_items oi ON o.id = oi.order_id
                       JOIN products p ON oi.product_id = p.id
                       WHERE o.id = ? AND p.user_id = ?";
        
        $verify_stmt = $conn->prepare($verify_sql);
        $verify_stmt->bind_param("ii", $order_id, $current_user_id);
        $verify_stmt->execute();
        
        if ($verify_stmt->get_result()->num_rows > 0) {
            // Verification successful, proceed with update
            $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_status, $order_id);
            if ($update_stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Order status updated.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
            }
        } else {
            // Verification failed: This order does not belong to this admin
            echo json_encode(['status' => 'error', 'message' => 'Permission denied.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data provided.']);
    }
    exit();
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action.']);
?>