<?php
session_start();
header('Content-Type: application/json');
require_once '../../core/dbConfig.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['action'])) {
    echo json_encode([
        "status" => "error",
        "message" => "invalid request"
    ]);
    exit;
}

$action = $data["action"];

switch($action) {
    case 'createOrder':
        $user_od = $_SESSION['user']['id'] ?? null;
        $payment = $data['paymentAmount'];
        $total = $data['total'];
        $change = $payment - $total;
        $items = $data['items'];

        if ($payment < $total) {
            echo json_encode([
                "status" => "error",
                "message" => "insufficient money"
            ]);
            exit;
        }

        try {
            $pdo->beginTransaction();

            // Insert into orders table
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, payment_amount, change_amount) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user_id, $total, $payment, $change]);
            $order_id = $pdo->lastInsertId();

            // Insert each order item to know which items the customer/cashier picked
            $itemStmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, qty, price, subtotal)
                VALUES (?, (SELECT id FROM products WHERE name = ? LIMIT 1), ?, ?, ?)
            ");

            foreach ($items as $item) {
                $price = $item['subtotal'] / $item['qty'];
                $itemStmt->execute([$order_id, $item['name'], $item['qty'], $price, $item['subtotal']]);
            }

            $pdo->commit();

            echo json_encode([
                "status" => "success",
                "message" => "Order created successfully! Change: ₱" . number_format($change, 2),
                "order_id" => $order_id,
                "change" => $change
            ]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
        break;

        default:
            echo json_encode(["status" => "error", "message" => "Unknown action"]);
            break;
    }


?>