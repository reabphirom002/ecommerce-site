<?php
include 'templates/header.php';

// Get product ID from the URL, ensure it's an integer
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    // If no valid ID is provided, redirect to home
    header('Location: index.php');
    exit();
}

// Fetch the specific product from the database
$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';
$stmt = $conn->prepare("SELECT id, name_{$lang_col} as name, description_{$lang_col} as description, price, image, stock FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // If no product with that ID exists, redirect to home
    header('Location: index.php');
    exit();
}

$product = $result->fetch_assoc();
?>

<div class="container my-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-5 mb-4 mb-lg-0">
            <div class="product-image-container shadow-lg">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="h2 fw-bold accent-color mb-4">$<?php echo number_format($product['price'], 2); ?></p>

            <p class="lead text-white-50"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <div class="d-flex align-items-center mb-4">
                <h5 class="me-3 mb-0"><?php echo $lang['stock_availability']; ?>:</h5>
                <?php if ($product['stock'] > 0): ?>
                    <span class="badge bg-success fs-6"><?php echo $lang['in_stock']; ?> (<?php echo $product['stock']; ?> <?php echo $lang['items_left']; ?>)</span>
                <?php else: ?>
                    <span class="badge bg-danger fs-6"><?php echo $lang['out_of_stock']; ?></span>
                <?php endif; ?>
            </div>

            <div class="d-grid gap-2 d-md-block">
                <button class="btn btn-accent btn-lg px-5 add-to-cart-btn" data-id="<?php echo $product['id']; ?>" <?php echo ($product['stock'] <= 0) ? 'disabled' : ''; ?>>
                    <i class="bi bi-cart-plus-fill"></i> <?php echo $lang['add_to_cart']; ?>
                </button>
                <a href="index.php" class="btn btn-outline-secondary btn-lg"><?php echo $lang['go_back']; ?></a>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>