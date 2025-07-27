<?php
header('Content-Type: application/json');
include 'conexion.php';

// Helper: read JSON input
function getJsonInput(): array {
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

// POST – Registrar movimiento
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = getJsonInput();
    if (!isset($in['lote_id'], $in['usuario_id'], $in['cantidad'], $in['tipo'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "INSERT INTO movimientos_inventario
               (lote_id, usuario_id, cantidad, tipo, fecha_mov)
             VALUES (:lid, :uid, :cant, :tipo, NOW())"
        );
        $stmt->execute([
            ':lid'  => (int)$in['lote_id'],
            ':uid'  => (int)$in['usuario_id'],
            ':cant' => (int)$in['cantidad'],
            ':tipo' => $in['tipo'],
        ]);
        http_response_code(201);
        echo json_encode(['success' => true, 'mov_id' => (int)$db->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// GET – Listar movimientos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $rows = $db
            ->query("SELECT * FROM movimientos_inventario ORDER BY mov_id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $rows]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// PUT – Actualizar movimiento
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $in = getJsonInput();
    if (empty($in['mov_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta mov_id']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "UPDATE movimientos_inventario
                SET lote_id    = :lid,
                    usuario_id = :uid,
                    cantidad   = :cant,
                    tipo       = :tipo
              WHERE mov_id     = :mid"
        );
        $stmt->execute([
            ':lid'  => isset($in['lote_id'])    ? (int)$in['lote_id']    : null,
            ':uid'  => isset($in['usuario_id']) ? (int)$in['usuario_id'] : null,
            ':cant' => isset($in['cantidad'])   ? (int)$in['cantidad']   : null,
            ':tipo' => $in['tipo'] ?? null,
            ':mid'  => (int)$in['mov_id'],
        ]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Movimiento no encontrado']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// DELETE – Eliminar movimiento
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str($_SERVER['QUERY_STRING'], $qs);
    if (empty($qs['mov_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta mov_id']);
        exit;
    }
    try {
        $stmt = $db->prepare("DELETE FROM movimientos_inventario WHERE mov_id = :mid");
        $stmt->execute([':mid' => (int)$qs['mov_id']]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Movimiento no encontrado']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// Método no permitido
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;