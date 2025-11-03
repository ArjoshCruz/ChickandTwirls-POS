<?php
if (!isset($_SESSION['user']) || empty($_SESSION['user']['role'])) {
    echo "<div class='container text-center mt-5'>
            <h1 class='text-danger'>No Access</h1>
            <p>You do not have permission to view this page.</p>
          </div>";
    exit; 
}
?>
