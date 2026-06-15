<?php
// Eliminar session_start() de aquí
require_once 'models/UserModel.php';

class AuthController {
    private $userModel;
    
    public function __construct($pdo) {
        $this->userModel = new UserModel($pdo);
    }
    
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ["error" => "Todos los campos son obligatorios"];
        }
        
        $user = $this->userModel->findByEmail($email);
        
        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            return ["error" => "Credenciales incorrectas"];
        }
        
        // Iniciar sesión solo si no está activa
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nombre'] = $user['nombre'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_rol'] = $user['rol'];
        $_SESSION['logged_in'] = true;
        
        return ["success" => true, "rol" => $user['rol']];
    }
    
    public function isLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }
    
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        return true;
    }
    
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'nombre' => $_SESSION['user_nombre'],
                'email' => $_SESSION['user_email'],
                'rol' => $_SESSION['user_rol']
            ];
        }
        return null;
    }
}
?>