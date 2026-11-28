<?php
include 'templates/header.php';

// Get the logged-in admin's ID from the session
$current_user_id = $_SESSION['admin_id'];

// --- DATA FETCHING FOR ADMIN DASHBOARD (MULTI-TENANT VERSION) ---

// 1. Calculate Total Revenue from products sold by THIS admin
$revenue_stmt = $conn->prepare(
    "SELECT SUM(oi.price * oi.quantity) as total_revenue 
     FROM order_items oi
     JOIN products p ON oi.product_id = p.id
     WHERE p.user_id = ?");
$revenue_stmt->bind_param("i", $current_user_id);
$revenue_stmt->execute();
$total_revenue = $revenue_stmt->get_result()->fetch_assoc()['total_revenue'] ?? 0;

// 2. Count Total Orders containing products from THIS admin
$order_stmt = $conn->prepare(
    "SELECT COUNT(DISTINCT o.id) as total 
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.user_id = ?");
$order_stmt->bind_param("i", $current_user_id);
$order_stmt->execute();
$order_count = $order_stmt->get_result()->fetch_assoc()['total'];

// 3. Count Total Products owned by THIS admin
$product_stmt = $conn->prepare("SELECT COUNT(*) as total FROM products WHERE user_id = ?");
$product_stmt->bind_param("i", $current_user_id);
$product_stmt->execute();
$product_count = $product_stmt->get_result()->fetch_assoc()['total'];

// 4. Count Total Admins/Users (this remains global)
$admin_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

// 5. Fetch 5 Recent Orders containing products from THIS admin
$recent_orders_stmt = $conn->prepare(
    "SELECT DISTINCT o.* 
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.user_id = ?
     ORDER BY o.created_at DESC LIMIT 5");
$recent_orders_stmt->bind_param("i", $current_user_id);
$recent_orders_stmt->execute();
$recent_orders_result = $recent_orders_stmt->get_result();
?>

<!-- Custom CSS for the Dashboard Cards -->
<style>
    .stat-card .border-left-primary { border-left: .25rem solid #4e73df!important; }
    .stat-card .border-left-success { border-left: .25rem solid #1cc88a!important; }
    .stat-card .border-left-info { border-left: .25rem solid #36b9cc!important; }
    .stat-card .border-left-warning { border-left: .25rem solid #f6c23e!important; }
    .text-gray-300 { color: #dddfeb!important; }
    .text-gray-800 { color: #5a5c69!important; }
    .font-weight-bold { font-weight: 700!important; }
    .text-xs { font-size: .8rem; }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
    </div>
    <div class="row">
        <!-- Cards -->
        <div class="col-xl-3 col-md-6 mb-4"><div class="card border-left-primary shadow h-100 py-2 stat-card"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-primary text-uppercase mb-1">My Revenue</div><div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo number_format($total_revenue, 2); ?></div></div><div class="col-auto"><i class="bi bi-cash-coin fs-2 text-gray-300"></i></div></div></div></div></div>
        <div class="col-xl-3 col-md-6 mb-4"><div class="card border-left-success shadow h-100 py-2 stat-card"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-success text-uppercase mb-1">My Orders</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $order_count; ?></div></div><div class="col-auto"><i class="bi bi-clipboard-data-fill fs-2 text-gray-300"></i></div></div></div></div></div>
        <div class="col-xl-3 col-md-6 mb-4"><div class="card border-left-info shadow h-100 py-2 stat-card"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-info text-uppercase mb-1">My Products</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $product_count; ?></div></div><div class="col-auto"><i class="bi bi-box-seam-fill fs-2 text-gray-300"></i></div></div></div></div></div>
        <div class="col-xl-3 col-md-6 mb-4"><div class="card border-left-warning shadow h-100 py-2 stat-card"><div class="card-body"><div class="row no-gutters align-items-center"><div class="col mr-2"><div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Admins</div><div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $admin_count; ?></div></div><div class="col-auto"><i class="bi bi-person-gear fs-2 text-gray-300"></i></div></div></div></div></div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">My Recent Orders</h6></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Order ID</th><th>Customer Name</th><th>Total Amount</th><th>Status</th><th>Order Date</th></tr></thead>
                    <tbody>
                        <?php if ($recent_orders_result->num_rows > 0): ?>
                            <?php while($order = $recent_orders_result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($order['order_status']); ?></span></td>
                                    <td><?php echo date('d M Y, H:i A', strtotime($order['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No recent orders found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>