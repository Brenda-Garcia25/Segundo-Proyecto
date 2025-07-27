<?php
// backend/register.php

require 'conexion.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
if (!isset($data['nombre_usuario'], $data['correo'], $data['password'], $data['rol'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Faltan datos obligatorios']);
    exit;
}

$roles = ['Administrador', 'Owner', 'Designer'];
if (!in_array($data['rol'], $roles, true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Rol no válido']);
    exit;
}

// Verificar duplicado
$stmt = $db->prepare("SELECT usuario_id FROM usuarios WHERE correo = :correo");
$stmt->execute([':correo' => $data['correo']]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'Correo ya registrado']);
    exit;
}

// Hashear la contraseña de forma segura
$passwordHash = password_hash($data['password'], PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios
  (nombre_usuario, correo, password_hash, rol, fecha_registro)
  VALUES (:nombre, :correo, :password_hash, :rol, CURDATE())";

$stmt = $db->prepare($sql);

try {
    $stmt->execute([
        ':nombre'        => $data['nombre_usuario'],
        ':correo'        => $data['correo'],
        ':password_hash' => $passwordHash,
        ':rol'           => $data['rol']
    ]);
    http_response_code(201);
    echo json_encode([
        'success'    => true,
        'usuario_id' => (int)$db->lastInsertId()
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al registrar: ' . $e->getMessage()]);
}