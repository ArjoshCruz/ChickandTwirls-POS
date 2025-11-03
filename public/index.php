<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <?php include 'nav.php'; ?>

  <main class="container py-4">
    <header class="text-center mb-5">
      <hr>
      <h1 class="h1 fw-bold">Welcome to <span class="text-danger">Chick & Twirls</span></h1>
      <h2 class="lead text-decoration-underline">A flavorful italian twist!</h2>
      <hr>
    </header>

    <div class="row">
      <!-- Menu area -->
      <div class="col-md-8 mb-4">
        <div class="card">
          <div class="card-body">
            <h2 class="h5 mb-3">Menu</h2>
            <div id="menuItems" class="row">
              <!-- Products area -->
            </div>
          </div>
        </div>
      </div>

      <!-- Ordered Items -->
      <div class="col-md-4 mb-4">
        <div class="card position-sticky" style="top: 20px;">
          <div class="card-body">
            <h2 class="h5 mb-3 d-flex justify-content-between">Ordered Items <span class="text-danger" style="cursor: pointer;" onclick="location.reload()" title="Clear cart">[-]</span></h2>
            <div id="orderedItems" class="mb-3"></div>
            <div>
              <h3 class="h6 mb-2">Total</h3>
              <input id="paymentAmount" type="text" class="form-control mb-2 " placeholder="Enter the amount here">
              <button class="pay btn btn-success w-100">Pay Now</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="text-center mt-5 text-muted small">
    <p>© <?= date('Y') ?> Chick & Twirl. All rights reserved.</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="js/index.js"></script>
</body>
</html>
