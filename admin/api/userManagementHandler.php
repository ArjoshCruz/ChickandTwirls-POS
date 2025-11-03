<?php
session_start();
header('Content-Type: application/json');
require_once '../../core/dbConfig.php';

$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$formData = $input;

switch ($action) {
    case 'getAllUsers':
        $stmt = $pdo->prepare("SELECT * FROM users ORDER BY date_added DESC");
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "status" => "success",
            "data" => $users
        ]);
        break;
        
    case 'updateStatus':
        $userId = $input['userId'] ?? '';
        $status = $input['status'] ?? '';

        if (empty($userId) || empty($status)) {
            echo json_encode([
                "status" => "error",
                "message" => "Missing user ID or status."
            ]);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$status, $userId]);

        echo json_encode([
            "status" => "success",
            "message" => "User status updated successfully."
        ]);
        break;

    case 'deleteUser':
        $userId = $input['userId'] ?? '';
        if (empty($userId)) {
            echo json_encode([
                "status" => "error",
                "message" => "User ID is missing."
            ]);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);

        echo json_encode([
            "status" => "success", 
            "message" => "User deleted successfully."]);

        break;


    default:
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
        break;
    }
?>