<?php
/**
 * CRUD de productos protegido con JWT y control de roles
 * Casos de prueba: ALI-TC-AUTH-003 (acceso sin token)
 */
header('Content-Type: application/json');

// Cargar dependencias JWT y middlewares
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/config/database.php';

// 1. Verificación de token y rol (CRÍTICO para ALI-TC-AUTH-003)
try {
    $payload = RoleMiddleware::require('Administrador', 'Owner', 'Designer');
    $db = DB::connection();
} catch (Exception $e) {
    // Esta línea se ejecutará en ALI-TC-AUTH-003 cuando no hay token
    http_response_code(401);
    echo json_encode(['error' => 'Token required']);
    exit;
}

// 2. Manejo de petición POST → Crear producto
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
            ':s' => $input['stock'] ?? 0
        ]);
        http_response_code(201);
        echo json_encode([
            'success' => true,
            'producto_id' => $db->lastInsertId()
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 3. Manejo de petición GET → Listar productos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Paginación y filtros opcionales
    $limit = max(1, (int)($_GET['limit'] ?? 50));
    $offset = max(0, (int)($_GET['offset'] ?? 0));
    $sort = in_array($_GET['sort'] ?? '', ['nombre','precio','stock'], true) 
            ? $_GET['sort'] : 'producto_id';
    $order = ($_GET['order'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

    $filtro = '';
    $param = [];
    if (!empty($_GET['nombre'])) {
        $filtro = 'WHERE nombre LIKE :f ';
        $param = [':f' => '%' . $_GET['nombre'] . '%'];
    }

    $sql = "SELECT * FROM productos $filtro
            ORDER BY $sort $order
            LIMIT :l OFFSET :o";

    try {
        $stmt = $db->prepare($sql);
        foreach ($param as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':l', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':o', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        echo json_encode([
            'success' => true,
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC)
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// 4. Manejo de petición PUT → Actualizar producto
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['producto_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta producto_id']);
        exit;
    }

    try {
        $stmt = $db->prepare("
            UPDATE productos
               SET nombre = :n, descripcion = :d, precio = :p, stock = :s
             WHERE producto_id = :id
        ");
        $stmt->execute([
            ':n' => $input['nombre'] ?? '',
            ':d' => $input['descripcion'] ?? '',
            ':p' => $input['precio'] ?? 0,
            ':s' => $input['stock'] ?? 0,
            ':id' => $input['producto_id']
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

// 5. Manejo de petición DELETE → Eliminar producto
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str($_SERVER['QUERY_STRING'] ?? '', $qs);

    if (empty($qs['producto_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta producto_id']);
        exit;
    }

    try {
        $stmt = $db->prepare('DELETE FROM productos WHERE producto_id = :id');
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

// 6. Métodos no permitidos
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;