<?php session_start(); 

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>User Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php 
        include '../api/superadminChecker.php';
        include '../../public/nav.php';
    ?>
    <main class="container mt-5">
        <hr>
        <h2 class="mb-3 text-center fw-bold h1">Manage <span class="text-danger">Users</span></h2>
        <h3 class="lead text-center">Register, change the status, or delete a cashier</h3>
        <hr>

        <div class="text-center">
            <button id="addCashiertBtn" class="btn btn-primary mb-3 w-25" data-bs-toggle="modal" data-bs-target="#addCashierModal">Add Cashier</button>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Fullname</th>
                <th>Username</th>
                <th>Role</th>
                <th>Status</th>
                <th>Date Added</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody id="usersTableBody"></tbody>
        </table>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="addCashierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Cashier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addCashierForm">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" id="fullname" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" id="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" id="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" id="confirmPassword" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select id="role" class="form-select" required>
                    <option value="admin">Admin</option>
                    </select>
                </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button class="btn btn-success" id="saveCashierBtn">Save</button>
            </div>
            </div>
        </div>
    </div>

    <footer class="text-center mt-5 text-muted small">
        <p>© <?= date('Y') ?> Chick & Twirl. All rights reserved.</p>
    </footer>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="script/userManagement.js"></script>
</body>
</html>
