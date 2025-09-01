<?php
// Database connection
$host = 'localhost';
$db   = 'UniqueAbilities';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'add_product') {
        $stmt = $conn->prepare("INSERT INTO catalog (name, price, img, category) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdss", $_POST['name'], $_POST['price'], $_POST['img'], $_POST['category']);
        echo $stmt->execute() ? "Product added successfully!" : "Failed to add product!";
        $stmt->close();
    }

    if ($action == 'update_product') {
        $stmt = $conn->prepare("UPDATE catalog SET name=?, price=?, img=?, category=? WHERE id=?");
        $stmt->bind_param("sdssi", $_POST['name'], $_POST['price'], $_POST['img'], $_POST['category'], $_POST['id']);
        echo $stmt->execute() ? "Product updated successfully!" : "Update failed!";
        $stmt->close();
    }

    if ($action == 'delete_product') {
        $stmt = $conn->prepare("DELETE FROM catalog WHERE id=?");
        $stmt->bind_param("i", $_POST['id']);
        echo $stmt->execute() ? "Product deleted successfully!" : "Failed to delete product!";
        $stmt->close();
    }

    exit;
}

// Fetch all products for display
$products = $conn->query("SELECT * FROM catalog");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Manage Catalog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        .centered-table {
            width: 80%; /* Table takes 60% of the screen */
            margin: auto; /* Center align the table */
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h1 class="text-center text-primary">Admin Panel - Manage Catalog</h1>

    <!-- Add Product Form -->
    <div class="card mt-4 centered-table">
        <div class="card-header">Add New Product</div>
        <div class="card-body">
            <form id="addProductForm">
                <input type="hidden" name="action" value="add_product">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price (BDT)</label>
                    <input type="number" class="form-control" name="price" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image URL</label>
                    <input type="text" class="form-control" name="img" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" class="form-control" name="category" required>
                </div>
                <button type="submit" class="btn btn-success">Add Product</button>
            </form>
        </div>
    </div>

    <!-- Display Products Table -->
    <h2 class="mt-4 text-center">Manage Products</h2>
    <table class="table table-bordered mt-3 centered-table">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price (BDT)</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="productList">
            <?php while ($row = $products->fetch_assoc()) { ?>
                <tr id="product<?= $row['id']; ?>">
                    <td><img src="<?= $row['img']; ?>" width="60" height="60" alt="Product"></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['price']; ?></td>
                    <td><?= $row['category']; ?></td>
                    <td>
                        <button class="btn btn-primary btn-sm" onclick="openUpdateModal(<?= $row['id']; ?>)">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteProduct(<?= $row['id']; ?>)">Delete</button>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- Update Product Modal -->
<div id="updateProductModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="updateProductForm">
                    <input type="hidden" name="action" value="update_product">
                    <input type="hidden" name="id" id="updateProductId">
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" class="form-control" name="name" id="updateProductName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Price (BDT)</label>
                        <input type="number" class="form-control" name="price" id="updateProductPrice" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image URL</label>
                        <input type="text" class="form-control" name="img" id="updateProductImg" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-control" name="category" id="updateProductCategory" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Add Product
$('#addProductForm').submit(function(e) {
    e.preventDefault();
    $.post('admin.php', $(this).serialize(), function(response) {
        alert(response);
        location.reload();
    });
});

// Open Update Modal
function openUpdateModal(id) {
    var row = $('#product' + id);
    $('#updateProductId').val(id);
    $('#updateProductName').val(row.find('td:eq(1)').text());
    $('#updateProductPrice').val(row.find('td:eq(2)').text());
    $('#updateProductImg').val(row.find('img').attr('src'));
    $('#updateProductCategory').val(row.find('td:eq(3)').text());

    $('#updateProductModal').modal('show');
}

// Update Product
$('#updateProductForm').submit(function(e) {
    e.preventDefault();
    $.post('admin.php', $(this).serialize(), function(response) {
        alert(response);
        location.reload();
    });
});

// Delete Product
function deleteProduct(id) {
    if (confirm('Are you sure you want to delete this product?')) {
        $.post('admin.php', { action: 'delete_product', id: id }, function(response) {
            alert(response);
            location.reload();
        });
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
