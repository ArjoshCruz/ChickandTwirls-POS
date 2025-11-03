<?php
session_start();
header('Content-Type: application/json');
require_once '../../core/dbConfig.php';

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

switch ($action) {
    case 'getAllProducts':
        $stmt = $pdo->prepare("
            SELECT p.*, u.fullname 
            FROM products p
            LEFT JOIN users u ON p.added_by = u.id
            ORDER BY p.date_added ASC
        ");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "data" => $products
        ]);
        break;
}
?>