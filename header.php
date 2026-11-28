<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['lang']; ?>">

<head>
    <!-- ... (head content is the same) ... -->
</head>

<body class="bg-dark text-white">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-gem accent-color"></i> PHIROM LUXE</a>
            <div class="d-flex align-items-center">
                <!-- Language Dropdown -->
                <div class="dropdown me-3">
                    <button class="btn btn-outline-secondary dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown"><i class="bi bi-translate"></i></button>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                        <li><a class="dropdown-item" href="?lang=en"><?php echo $lang['english']; ?></a></li>
                        <li><a class="dropdown-item" href="?lang=kh"><?php echo $lang['khmer']; ?></a></li>
                    </ul>
                </div>
                <!-- Cart Button -->
                <a href="cart.php" class="btn btn-accent position-relative me-3">
                    <i class="bi bi-cart-fill"></i>
                    <span id="cart-count-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>
                    </span>
                </a>
                <!-- Customer Auth Section -->
                <div class="dropdown">
                    <?php if (isset($_SESSION['customer_loggedin'])): ?>
                        <button class="btn btn-outline-light dropdown-toggle btn-sm" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['customer_name']); ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark">
                            <!-- You can add profile link here later -->
                            <li><a class="dropdown-item" href="customer_logout.php"><?php echo $lang['log_in']; // Re-use key, should be 'Logout' 
                                                                                    ?></a></li>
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
    <!-- ... (The rest of the header file remains the same) ... -->