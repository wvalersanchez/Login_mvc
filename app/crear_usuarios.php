<?php
// app/crear_usuarios.php
$password = '123456';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Contraseña: " . $password . "\n";
echo "Hash generado: " . $hash . "\n\n";

echo "Copia estas líneas en tu init.sql:\n\n";
echo "INSERT INTO users (nombre, email, password, rol) VALUES\n";
echo "('Administrador', 'admin@example.com', '$hash', 'admin'),\n";
echo "('Usuario Normal', 'usuario@example.com', '$hash', 'usuario');\n";
?>