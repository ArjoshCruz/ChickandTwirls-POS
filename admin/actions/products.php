<?php session_start(); 
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Products Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php 
        include '../api/roleChecker.php';
        include '../../public/nav.php';
    ?>
    <main class="container mt-5">
        <hr>
        <h2 class="mb-3 text-center fw-bold h1">Manage <span class="text-danger">Products</span></h2>
        <h3 class="lead text-center">Add or delete menu items which are visible in the kiosk</h3>
        <hr>
        
        <div class="text-center">
            <button id="addProductBtn" class="btn btn-primary mb-3 w-25" data-bs-toggle="modal" data-bs-target="#addProductModal">
                Add Product
            </button>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Image</th>
                <th>Added by</th>
                <th>Date Added</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="productsTableBody"></tbody>
        </table>
    </main>

    <footer class="text-center mt-5 text-muted small">
        <p>© <?= date('Y') ?> Chick & Twirl. All rights reserved.</p>
    </footer>

    <!-- Modal -->
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Add New Product</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <form id="addProductForm" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input name="productName" id="productName" type="text" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="productDescription" id="productDescription" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input name="productPrice" id="productPrice" type="number" step="0.01" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input name="productImage" id="productImage" type="file" class="form-control" accept="image/*">
            </div>
            </form>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-success" id="saveProductBtn">Save</button>
            </div> 
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="script/products.js"></script>
</body>
</html>
