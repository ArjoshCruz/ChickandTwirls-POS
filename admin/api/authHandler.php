<?php
session_start();
header('Content-Type: application/json');

require_once '../../core/dbConfig.php';

// Input 
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$formData = $input;

// Register cashier by superadmin only
if ($action === 'addCashier') {
    // Superadmin checker
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'superadmin') {
        echo json_encode([
            "status" => "error",
            "message" => "Access denied. Only superadmin can register cashiers."
        ]);
        exit;
    }

    $fullname = trim($formData['fullname'] ?? '');
    $username = trim($formData['username'] ?? '');
    $password = trim($formData['password'] ?? '');
    $confirm = trim($formData['confirm'] ?? '');
    $role = 'admin';
    $status = trim($formData['status'] ?? 'active');

    // Empty validation
    if (empty($fullname) || empty($username) ||empty($password) ||empty($confirm)) {
        echo json_encode([
            "status" => "error",
            "message" => "All fields are required."
        ]);
        exit;
    }

    // If password is less than 8 characters
    if (strlen($password) < 8) {
        echo json_encode([
            "status" => "error",
            "message" => "Password must be at least 8 characters."
        ]);
        exit;
    }

    // Password match validation
    if ($password !== $confirm) {
        echo json_encode([
            "status" => "error",
            "message" => "Passwords do not match."
        ]);
        exit;
    }

    // Username checker
    $check = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $check->execute([$username]);
    if ($check->rowCount() > 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Username already exists."
        ]);
        exit; 
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (fullname, username, password, role, status) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$fullname, $username, $hashed, $role, $status]);

    echo json_encode([
        "status" => "success",
        "message" => "Cashier registered successfully."
    ]);
    exit;
}

// Login for both superadmin and admin
if ($action === 'login') {
    $username = trim($formData['username'] ?? '');
    $password = trim($formData['password'] ?? '');

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        if ($user['status'] === 'suspended') {
            echo json_encode([
                "status" => "error",
                "message" => "Your account is suspended. You cannot log in."
            ]);
            exit;
        }
        
        $_SESSION['user'] = $user;

        echo json_encode([
            "status" => "success",
            "message" => "Login successful.",
            "role" => $user['role'],
            "username" => $user['username']
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid username or password."
        ]);
    }
    exit;
}


?>