<?php
include 'templates/header.php'; // The header with Luxe Hero Section
$lang_col = $_SESSION['lang'] == 'kh' ? 'kh' : 'en';
$result = $conn->query("SELECT id, name_{$lang_col} as name, price, image FROM products ORDER BY id DESC");
?>

<div class="row">
    <?php while ($product = $result->fetch_assoc()): ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="card product-card-luxe">
                <a href="product.php?id=<?php echo $product['id']; ?>" class="stretched-link"></a>
                <div class="card-img-container">
                    <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <!-- Hover Overlay and Action Button -->
                    <div class="card-overlay">
                        <div class="card-action">
                            <button class="btn btn-accent add-to-cart-btn" data-id="<?php echo $product['id']; ?>" style="position: relative; z-index: 2;">
                                <i class="bi bi-cart-plus-fill"></i> <?php echo $lang['add_to_cart']; ?>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                    <p class="card-text">$<?php echo number_format($product['price'], 2); ?></p>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'templates/footer.php'; ?>