<?php
session_start();
header('Content-Type: application/json');
require_once '../../core/dbConfig.php';

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

try {
    if ($action === 'getAllReports') {
        $startDate = trim($input['startDate'] ?? '');
        $endDate = trim($input['endDate'] ?? '');

        $query = "
            SELECT 
                o.id,
                o.total,
                o.payment_amount,
                o.change_amount,
                o.date_added,
                GROUP_CONCAT(CONCAT(p.name, ' x ', oi.qty) SEPARATOR ', ') AS order_items
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            LEFT JOIN products p ON oi.product_id = p.id
        ";

        $conditions = [];
        $params = [];

        if (!empty($startDate) && !empty($endDate)) {
            $conditions[] = "DATE(o.date_added) BETWEEN :startDate AND :endDate";
            $params[':startDate'] = $startDate;
            $params[':endDate'] = $endDate;
        } elseif (!empty($startDate)) {
            $conditions[] = "DATE(o.date_added) >= :startDate";
            $params[':startDate'] = $startDate;
        } elseif (!empty($endDate)) {
            $conditions[] = "DATE(o.date_added) <= :endDate";
            $params[':endDate'] = $endDate;
        }

        if ($conditions) {
            $query .= " WHERE " . implode(' AND ', $conditions);
        }

        $query .= " GROUP BY o.id ORDER BY o.date_added DESC";

        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Computation for total based by date
        $totalQuery = "SELECT SUM(o.total) AS total_sum FROM orders o";
        if ($conditions) {
            $totalQuery .= " WHERE " . implode(' AND ', $conditions);
        }

        $totalStmt = $pdo->prepare($totalQuery);
        $totalStmt->execute($params);
        $totalSum = $totalStmt->fetch(PDO::FETCH_ASSOC)['total_sum'] ?? 0;

        echo json_encode([
            'status' => 'success',
            'data' => $reports,
            'total' => number_format($totalSum, 2)
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid action'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
