<?php
require_once 'config.php';
$error_message = '';
if (isset($_GET['reg_success'])) {
    $success_message = $lang['reg_success_message'];
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password, full_name FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $customer = $result->fetch_assoc();
        if (password_verify($password, $customer['password'])) {
            $_SESSION['customer_loggedin'] = true;
            $_SESSION['customer_id'] = $customer['id'];
            $_SESSION['customer_name'] = $customer['full_name'];
            // Redirect to the previous page or home
            $redirect_url = $_SESSION['redirect_url'] ?? 'index.php';
            unset($_SESSION['redirect_url']);
            header("Location: " . $redirect_url);
            exit();
        }
    }
    $error_message = $lang['invalid_credentials'];
}
include 'templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card bg-dark text-white border-secondary">
            <div class="card-body p-5">
                <h3 class="card-title text-center mb-4"><?php echo $lang['log_in']; ?></h3>
                <?php if (!empty($error_message)): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
                <?php if (!empty($success_message)): ?><div class="alert alert-success"><?php echo $success_message; ?></div><?php endif; ?>
                <form action="customer_login.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['email_address']; ?></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['password']; ?></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-accent"><?php echo $lang['login_button']; ?></button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="customer_register.php" class="text-white-50"><?php echo $lang['no_account_question']; ?> <?php echo $lang['sign_up']; ?></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'templates/footer.php'; ?>