<?php
// backend/login.php

require 'conexion.php';              // conexión define $db
header('Content-Type: application/json');

// 1. Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// 2. Leer y validar JSON de entrada
$in = json_decode(file_get_contents('php://input'), true);
if (!is_array($in) || empty($in['correo']) || empty($in['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan correo o contraseña']);
    exit;
}

// 3. Preparar consulta usando PDO
$stmt = $db->prepare(
    "SELECT 
        usuario_id, 
        nombre_usuario, 
        correo, 
        password_hash, 
        rol
     FROM usuarios
     WHERE correo = :correo"
);
$stmt->execute([':correo' => $in['correo']]);
$user = $stmt->fetch();

// 4. Verificar credenciales sin exponer contraseña
if (
    !$user ||
    !password_verify($in['password'], $user['password_hash'])
) {
    http_response_code(401);
    echo json_encode(['error' => 'Credenciales inválidas']);
    exit;
}

// 5. Generar token seguro
$token = bin2hex(random_bytes(32));

// 6. Responder sin exponer contraseña ni hash
http_response_code(200);
echo json_encode([
    'success'        => true,
    'usuario_id'     => (int)$user['usuario_id'],
    'nombre_usuario' => $user['nombre_usuario'],
    'correo'         => $user['correo'],
    'rol'            => $user['rol'],
    'token'          => $token
]);