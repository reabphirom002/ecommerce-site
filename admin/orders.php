<?php
include 'templates/header.php';
$current_user_id = $_SESSION['admin_id'];
$sql = "SELECT DISTINCT o.* 
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE p.user_id = ?
        ORDER BY o.created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$orders = $stmt->get_result();

// Define statuses and their corresponding badge colors
$status_colors = [
    'Pending' => 'bg-warning text-dark',
    'Processing' => 'bg-info text-dark',
    'Shipped' => 'bg-primary',
    'Completed' => 'bg-success',
    'Cancelled' => 'bg-danger'
];
?>

<h1 class="h2">Manage My Orders</h1>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Total</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if($orders->num_rows > 0): ?>
                <?php while ($order = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                        <td>$<?php echo $order['total_amount']; ?></td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm dropdown-toggle <?php echo $status_colors[$order['order_status']] ?? 'bg-secondary'; ?>" type="button" data-bs-toggle="dropdown">
                                    <?php echo htmlspecialchars($order['order_status']); ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php foreach($status_colors as $status => $color): ?>
                                    <li><a class="dropdown-item status-change-btn" href="#" data-order-id="<?php echo $order['id']; ?>" data-status="<?php echo $status; ?>"><?php echo $status; ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </td>
                        <td><?php echo date('d M Y, H:i A', strtotime($order['created_at'])); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center">No orders found.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add jQuery to the footer of this page -->
<?php include 'templates/footer.php'; ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    $('.status-change-btn').on('click', function(e) {
        e.preventDefault(); // Prevent default link behavior
        
        var orderId = $(this).data('order-id');
        var newStatus = $(this).data('status');
        var button = $(this).closest('.dropdown').find('.dropdown-toggle');
        
        // Optimistic UI update: Change button text immediately
        var originalText = button.text().trim();
        button.text('Updating...');

        $.ajax({
            type: 'POST',
            url: 'ajax_admin_handler.php',
            data: {
                action: 'update_order_status',
                order_id: orderId,
                status: newStatus
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // On success, reload the page to get the correct new color and data
                    location.reload();
                } else {
                    // On error, revert button text and show alert
                    alert('Error: ' + response.message);
                    button.text(originalText);
                }
            },
            error: function() {
                alert('An unknown error occurred.');
                button.text(originalText);
            }
        });
    });
});
</script>