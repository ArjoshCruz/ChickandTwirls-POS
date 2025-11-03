<?php 
if (isset($_SESSION['user']) && !empty($_SESSION['user']['role'])) {
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-light py-3" href="index.php">Chick & Twirl</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-2">
        <li class="nav-item">
          <a class="nav-link text-light" href="/order-management-system/admin/actions/dashboard.php">Dashboard</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="/order-management-system/public/index.php">Kiosk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="/order-management-system/admin/actions/products.php">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-light" href="/order-management-system/admin/actions/reports.php">Reports</a>
        </li>

        <?php if ($_SESSION['user']['role'] === 'superadmin'): ?>
        <li class="nav-item">
          <a class="nav-link text-light" href="/order-management-system/admin/actions/userManagement.php">User Management</a>
        </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link text-danger fw-bold" href="/order-management-system/admin/acc/logout.php">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<?php } ?>
