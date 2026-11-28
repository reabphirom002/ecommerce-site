<?php
include 'templates/header.php';

// Get the logged-in admin's ID from the session
$current_user_id = $_SESSION['admin_id'];

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $id = $_POST['id'];
    $name_en = $_POST['name_en'];
    $name_kh = $_POST['name_kh'];
    $desc_en = $_POST['description_en'];
    $desc_kh = $_POST['description_kh'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image_name = $_POST['current_image'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "../uploads/";
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    }

    if (empty($id)) {
        // ADD user_id to the INSERT query
        $stmt = $conn->prepare("INSERT INTO products (name_en, name_kh, description_en, description_kh, price, stock, image, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssdisi", $name_en, $name_kh, $desc_en, $desc_kh, $price, $stock, $image_name, $current_user_id);
    } else {
        // ADD user_id check to the UPDATE query to ensure an admin can only edit their own product
        $stmt = $conn->prepare("UPDATE products SET name_en=?, name_kh=?, description_en=?, description_kh=?, price=?, stock=?, image=? WHERE id=? AND user_id=?");
        $stmt->bind_param("ssssdisii", $name_en, $name_kh, $desc_en, $desc_kh, $price, $stock, $image_name, $id, $current_user_id);
    }
    $stmt->execute();
    header("Location: products.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // ADD user_id check to the DELETE query
    $stmt = $conn->prepare("DELETE FROM products WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $id, $current_user_id);
    $stmt->execute();
    header("Location: products.php");
    exit();
}

// MODIFY the SELECT query to fetch only products belonging to the current admin
$stmt = $conn->prepare("SELECT * FROM products WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$products = $stmt->get_result();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h2">Manage My Products</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-plus-circle-fill"></i> Add Product</button>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr><th>Image</th><th>Name (EN)</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php while ($p = $products->fetch_assoc()): ?>
                <tr>
                    <td><img src="../uploads/<?php echo htmlspecialchars($p['image']); ?>" width="50"></td>
                    <td><?php echo htmlspecialchars($p['name_en']); ?></td>
                    <td>$<?php echo $p['price']; ?></td>
                    <td><?php echo $p['stock']; ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning editBtn" data-product='<?php echo json_encode($p); ?>' data-bs-toggle="modal" data-bs-target="#productModal"><i class="bi bi-pencil-square"></i></button>
                        <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="bi bi-trash-fill"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Product Modal (HTML is the same) -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="products.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header"><h5 class="modal-title" id="modalTitle">Add Product</h5></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="product_id">
                    <input type="hidden" name="current_image" id="current_image">
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label>Name (EN)</label><input type="text" name="name_en" id="name_en" class="form-control" required></div></div>
                        <div class="col-md-6"><div class="mb-3"><label>Name (KH)</label><input type="text" name="name_kh" id="name_kh" class="form-control" required></div></div>
                    </div>
                    <div class="mb-3"><label>Description (EN)</label><textarea name="description_en" id="description_en" class="form-control" rows="3"></textarea></div>
                    <div class="mb-3"><label>Description (KH)</label><textarea name="description_kh" id="description_kh" class="form-control" rows="3"></textarea></div>
                    <div class="row">
                        <div class="col-md-6"><div class="mb-3"><label>Price ($)</label><input type="number" step="0.01" name="price" id="price" class="form-control" required></div></div>
                        <div class="col-md-6"><div class="mb-3"><label>Stock</label><input type="number" name="stock" id="stock" class="form-control" required></div></div>
                    </div>
                    <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" name="save_product" class="btn btn-primary">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const productModal = document.getElementById('productModal');
        productModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const form = this.querySelector('form');
            form.reset();
            const modalTitle = this.querySelector('.modal-title');
            if (button.classList.contains('editBtn')) {
                modalTitle.textContent = 'Edit Product';
                const product = JSON.parse(button.dataset.product);
                document.getElementById('product_id').value = product.id;
                document.getElementById('name_en').value = product.name_en;
                document.getElementById('name_kh').value = product.name_kh;
                document.getElementById('description_en').value = product.description_en;
                document.getElementById('description_kh').value = product.description_kh;
                document.getElementById('price').value = product.price;
                document.getElementById('stock').value = product.stock;
                document.getElementById('current_image').value = product.image;
            } else {
                modalTitle.textContent = 'Add Product';
                document.getElementById('product_id').value = '';
            }
        });
    });
</script>

<?php include 'templates/footer.php'; ?>