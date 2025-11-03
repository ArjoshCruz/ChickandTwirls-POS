<?php
session_start();
header('Content-Type: application/json');
require_once '../../core/dbConfig.php';

$action = $_POST['action'] ?? ($_GET['action'] ?? '');

switch ($action) {
    case 'getAllProducts':
        $stmt = $pdo->prepare("
            SELECT p.*, u.fullname as fullname
            FROM products p
            LEFT JOIN users u ON p.added_by = u.id
            ORDER BY p.date_added DESC
        ");
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "data" => $products
        ]);
        
        break;

    case 'addProduct':
        $name = $_POST['productName'] ?? '';
        $description = $_POST['productDescription'] ?? '';
        $price = $_POST['productPrice'] ?? '';
        $imageName = null;

        if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../uploads/';
            if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);

            $fileTmp = $_FILES['productImage']['tmp_name'];
            $fileName = time() . '_' . basename($_FILES['productImage']['name']);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($fileTmp, $targetFile)) {
                $imageName = $fileName;
            } else {
                echo json_encode([
                    "status" => "error",
                    "message" => "Failed to move uploaded file. Check permissions."
                ]);
                exit;
            }

        }
        
        $addedBy = $_SESSION['user']['id'] ?? null;
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, added_by, date_added)
                            VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $description, $price, $imageName, $addedBy]);


        echo json_encode([
            "status" => "success", 
            "message" => "Product added successfully."]);
            
        break;

    case 'deleteProduct':
        $productId = $_POST['productId'] ?? '';
        if (empty($productId)) {
            echo json_encode([
                "status" => "error",
                "message" => "Product ID is missing."
            ]);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$productId]);

        echo json_encode([
            "status" => "success", 
            "message" => "Product deleted successfully."]);

        break;


    default:
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
        break;
}

?>