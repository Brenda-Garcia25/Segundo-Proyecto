<?php
header('Content-Type: application/json');
include 'conexion.php';

// 1. Manejo de petición POST → Crear producto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);

    // Validaciones básicas
    if (empty($input['nombre']) || !isset($input['precio'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }

    try {
        $stmt = $db->prepare("
            INSERT INTO productos (nombre, descripcion, precio, stock)
            VALUES (:n, :d, :p, :s)
        ");
        $stmt->execute([
            ':n' => $input['nombre'],
            ':d' => $input['descripcion'] ?? '',
            ':p' => $input['precio'],
            ':s' => $input['stock']       ?? 0
        ]);
        http_response_code(201);  // Created
        echo json_encode([
            'success'     => true,
            'producto_id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 2. Manejo de petición GET → Listar productos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $db->query("SELECT * FROM productos ORDER BY producto_id ASC");
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $productos]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 3. Manejo de petición PUT → Actualizar producto
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);

    // Validar que venga el ID
    if (empty($input['producto_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta producto_id']);
        exit;
    }

    try {
        $stmt = $db->prepare("
            UPDATE productos
               SET nombre      = :n,
                   descripcion = :d,
                   precio      = :p,
                   stock       = :s
             WHERE producto_id = :id
        ");
        $stmt->execute([
            ':n'   => $input['nombre']      ?? '',
            ':d'   => $input['descripcion'] ?? '',
            ':p'   => $input['precio']      ?? 0,
            ':s'   => $input['stock']       ?? 0,
            ':id'  => $input['producto_id']
        ]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado o sin cambios']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 4. Manejo de petición DELETE → Eliminar producto
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Se espera el id en query string: productos.php?producto_id=#
    parse_str($_SERVER['QUERY_STRING'], $qs);

    if (empty($qs['producto_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta producto_id']);
        exit;
    }

    try {
        $stmt = $db->prepare("DELETE FROM productos WHERE producto_id = :id");
        $stmt->execute([':id' => $qs['producto_id']]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Producto no encontrado']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 5. Otros métodos no permitidos
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;