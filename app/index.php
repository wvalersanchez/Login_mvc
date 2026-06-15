<?php
// Iniciar sesión solo una vez al inicio
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';
require_once 'controllers/AuthController.php';

$authController = new AuthController($pdo);

$action = $_GET['action'] ?? '';

if ($action === 'authenticate' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = $authController->login($email, $password);
    
    if (isset($result['success'])) {
        header("Location: index.php?action=dashboard");
    } else {
        $_SESSION['error'] = $result['error'];
        header("Location: index.php");
    }
    exit();
} elseif ($action === 'dashboard') {
    if (!$authController->isLoggedIn()) {
        header("Location: index.php");
        exit();
    }
    include 'views/dashboard.php';
} elseif ($action === 'logout') {
    $authController->logout();
    header("Location: index.php");
    exit();
} else {
    if ($authController->isLoggedIn()) {
        header("Location: index.php?action=dashboard");
    } else {
        include 'views/login.php';
    }
}
?>