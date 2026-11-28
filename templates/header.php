<?php
require_once __DIR__ . '/../config.php';

// --- NEW CART COUNT LOGIC - Counts items from DB if logged in ---
$cart_count = 0;
if (isset($_SESSION['customer_loggedin'])) {
    $customer_id = $_SESSION['customer_id'];
    $stmt = $conn->prepare("SELECT SUM(quantity) as total_items FROM cart_items WHERE customer_id = ?");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $cart_count = (int)($result['total_items'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $lang['page_title']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="bg-dark text-white">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-gem accent-color"></i>
                PHIROM LUXE
            </a>
            <div class="d-flex align-items-center">
                <!-- Language Dropdown -->
                <div class="dropdown me-3">
                    <button class="btn btn-outline-secondary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-translate"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item" href="?lang=en"><?php echo $lang['english']; ?></a></li>
                        <li><a class="dropdown-item" href="?lang=kh"><?php echo $lang['khmer']; ?></a></li>
                    </ul>
                </div>
                <!-- Cart Button -->
                <a href="cart.php" class="btn btn-accent position-relative me-3">
                    <i class="bi bi-cart-fill"></i>
                    <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo $cart_count; // Use the new variable from DB 
                        ?>
                    </span>
                </a>
                <!-- Customer Auth Section -->
                <div class="dropdown">
                    <?php if (isset($_SESSION['customer_loggedin'])): ?>
                        <button class="btn btn-outline-light dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <li><a class="dropdown-item" href="customer_logout.php"><i class="bi bi-box-arrow-right me-2"></i><?php echo $lang['log_out']; ?></a></li>
                        </ul>
                    <?php else: ?>
                        <a href="customer_login.php" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-in-right"></i> <?php echo $lang['log_in']; ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php
    // This logic prevents the Hero Banner from showing on pages other than index.php
    $current_page = basename($_SERVER['PHP_SELF']);
    if ($current_page == 'index.php'):
    ?>
        <!-- Hero Section -->
        <div class="container my-5">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                    <h1 class="display-3 fw-bolder mb-3"><?php echo $lang['hero_title_luxe']; ?></h1>
                    <p class="lead text-white-50 mb-4"><?php echo $lang['hero_subtitle_luxe']; ?></p>
                    <a href="#products" class="btn btn-accent btn-lg px-4"><?php echo $lang['hero_cta_button']; ?></a>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.pexels.com/photos/3756879/pexels-photo-3756879.jpeg?auto=compress&cs=tinysrgb&w=1260&h=750&dpr=1" class="img-fluid rounded-3 shadow-lg" alt="Fashion model">
                </div>
            </div>
        </div>
    <?php endif; ?>

    <main class="container my-5" id="products">
        <?php if ($current_page == 'index.php'): ?>
            <h2 class="text-center mb-5 fw-bold"><?php echo $lang['featured_collection']; ?></h2>
        <?php endif; ?>