<?php
include 'templates/header.php';
$order_id = $_GET['id'] ?? 0;
?>
<div class="text-center py-5">
    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
    <h1 class="mt-3"><?php echo $lang['order_placed_successfully']; ?></h1>
    <p class="lead"><?php echo $lang['your_order_id_is']; ?>: <strong>#<?php echo intval($order_id); ?></strong></p>
    <a href="index.php" class="btn btn-primary mt-3"><?php echo $lang['continue_shopping']; ?></a>
</div>
<?php include 'templates/footer.php'; ?>