<?php
require_once 'config.php';
$error_message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error_message = $lang['passwords_no_match'];
    } else {
        $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $error_message = $lang['user_exists'];
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt = $conn->prepare("INSERT INTO customers (full_name, email, password) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("sss", $full_name, $email, $hashed_password);
            if ($insert_stmt->execute()) {
                header("Location: customer_login.php?reg_success=true");
                exit();
            } else {
                $error_message = $lang['registration_error'];
            }
        }
    }
}
include 'templates/header.php';
?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card bg-dark text-white border-secondary">
            <div class="card-body p-5">
                <h3 class="card-title text-center mb-4"><?php echo $lang['create_account_title']; ?></h3>
                <?php if (!empty($error_message)): ?><div class="alert alert-danger"><?php echo $error_message; ?></div><?php endif; ?>
                <form action="customer_register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['full_name']; ?></label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['email_address']; ?></label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['password']; ?></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?php echo $lang['confirm_password']; ?></label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-accent"><?php echo $lang['register_button']; ?></button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="customer_login.php" class="text-white-50"><?php echo $lang['have_account_question']; ?> <?php echo $lang['log_in']; ?></a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include 'templates/footer.php'; ?>