<?php
session_start();
include '../api/roleChecker.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard | Chick & Twirl</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php include '../../public/nav.php'; ?>

  <main class="container py-5">
    <hr>
    <div class="text-center">
      <h1 class="fw-bold ">Welcome, <span class="text-danger"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>!</h1>
      <p class="lead text-secondary">Role: <span class="text-primary fw-semibold"><?= htmlspecialchars($_SESSION['user']['role']) ?></span></p>
    </div>
    <hr class="mb-5">

    <div class="row justify-content-center g-4">
      <!-- POS -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title text-dark mb-3">Kiosk</h5>
            <p class="text-muted">Check to see what does the kiosk looks like</p>
            <a href="/order-management-system/public/index.php" class="btn btn-danger w-100">Go to Chick & Twirls' Kiosk</a>
          </div>
        </div>
      </div>

      <!-- Products Management -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title text-dark mb-3">Products Management</h5>
            <p class="text-muted">Add, edit, or delete products from the store inventory.</p>
            <a href="/order-management-system/admin/actions/products.php" class="btn btn-danger w-100">Manage Products</a>
          </div>
        </div>
      </div>

      <!-- Reports -->
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title text-dark mb-3">Reports</h5>
            <p class="text-muted">View daily sales reports and track performance.</p>
            <a href="/order-management-system/admin/actions/reports.php" class="btn btn-danger w-100">View Reports</a>
          </div>
        </div>
      </div>

      <!-- User Management (only visible to Superadmin) -->
      <?php if ($_SESSION['user']['role'] === 'superadmin'): ?>
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
          <div class="card-body text-center">
            <h5 class="card-title text-dark mb-3">User Management</h5>
            <p class="text-muted">Manage system users and their roles.</p>
            <a href="/order-management-system/admin/actions/userManagement.php" class="btn btn-danger w-100">Manage Users</a>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </main>

  <footer class="text-center mt-5 text-muted small">
    <p>© <?= date('Y') ?> Chick & Twirl. All rights reserved.</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
