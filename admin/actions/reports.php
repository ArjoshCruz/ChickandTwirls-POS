<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Reports Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php 
        include '../api/roleChecker.php';
        include '../../public/nav.php';
    ?>
    <main class="container mt-5">
        <hr>
        <h2 class="mb-3 text-center fw-bold h1">Report <span class="text-danger">Tracker</span></h2>
        <h3 class="lead text-center">Check the reports by using filter by date or print the table</h3>
        <hr>

        <div class="card p-3 mb-4">
            <h4 class="mb-3">Filter by Date</h4>
            <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="startDate" class="form-label">Start Date</label>
                <input type="date" id="startDate" class="form-control">
            </div>
            <div class="col-md-4">
                <label for="endDate" class="form-label">End Date</label>
                <input type="date" id="endDate" class="form-control">
            </div>
            <div class="col-md-4">
                <button id="filterBtn" class="btn btn-primary w-100">Apply Filter</button>
            </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-3 gap-3">
            <button onclick="reloadPage()" class="btn btn-danger">Reload</button>
            <button id="printBtn" class="btn btn-success">Print</button>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Order(/s)</th>
                <th>Total Cost Orders</th>
                <th>Customer Payment Amount</th>
                <th>Change Amount</th>
                <th>Date Added</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody id="reportsTableBody"></tbody>
        </table>
    </main>

    <footer class="text-center mt-5 text-muted small">
        <p>© <?= date('Y') ?> Chick & Twirl. All rights reserved.</p>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="script/reports.js"></script>
</body>
</html>
