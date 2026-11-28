<?php
include 'templates/header.php';

// Redirect if customer info is not in the session
if (!isset($_SESSION['checkout_data'])) {
    header('Location: checkout.php');
    exit();
}

$checkout_data = $_SESSION['checkout_data'];
$cart_items = $checkout_data['items'];
$total = $checkout_data['total'];

// Determine which language column to use
$lang_col = $_SESSION['lang'] == 'kh' ? 'name_kh' : 'name_en';
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card bg-dark text-white border-secondary">
            <div class="card-header text-center">
                <h4><?php echo $lang['payment_summary']; ?></h4>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <!-- QR Code Column -->
                    <div class="col-md-6 text-center border-end-md border-secondary mb-4 mb-md-0">
                        <h5><?php echo $lang['scan_to_pay']; ?></h5>
                        <p class="text-white-50">PHIROM MANAGER E-COMMERCE</p>

                        <!-- ======================================================= -->
                        <!-- THE CHANGE IS HERE: Replace this line with your QR Code -->
                        <!-- ======================================================= -->
                        <img src="uploads/payment-qr.png" class="img-fluid my-3" alt="Payment QR Code">

                        <h4 class="fw-bold"><?php echo $lang['total_due']; ?>: <span class="accent-color">$<?php echo number_format($total, 2); ?></span></h4>
                    </div>
                    <!-- Order Summary Column -->
                    <div class="col-md-6">
                        <h5><?php echo $lang['order_summary']; ?></h5>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($cart_items as $item): ?>
                                <li class="list-group-item bg-dark text-white d-flex justify-content-between">
                                    <span><?php echo htmlspecialchars($item[$lang_col]); ?> (x<?php echo $item['quantity']; ?>)</span>
                                    <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                                </li>
                            <?php endforeach; ?>
                            <li class="list-group-item bg-dark text-white d-flex justify-content-between fw-bold border-top border-secondary">
                                <span><?php echo $lang['grand_total']; ?></span>
                                <span>$<?php echo number_format($total, 2); ?></span>
                            </li>
                        </ul>
                        <div class="d-grid mt-4">
                            <form action="payment_handler.php" method="POST">
                                <button type="submit" id="confirmPaymentBtn" class="btn btn-accent btn-lg w-100">
                                    <?php echo $lang['confirm_payment']; ?>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'templates/footer.php'; ?>