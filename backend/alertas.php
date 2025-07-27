<?php
header('Content-Type: application/json');
include 'conexion.php';

// POST – Crear alerta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true);
    if (empty($in['tipo_alerta']) || !isset($in['lote_id'], $in['producto_id'], $in['fecha_alerta'], $in['leida'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "INSERT INTO alertas
             (tipo_alerta, lote_id, producto_id, fecha_alerta, leida)
             VALUES (:tipo, :lid, :pid, :falta, :leida)"
        );
        $stmt->execute([
            ':tipo'  => $in['tipo_alerta'],
            ':lid'   => (int)$in['lote_id'],
            ':pid'   => (int)$in['producto_id'],
            ':falta' => $in['fecha_alerta'],
            ':leida' => (int)$in['leida']
        ]);
        http_response_code(201);
        echo json_encode(['success' => true, 'alerta_id' => (int)$db->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// GET – Listar alertas
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $rows = $db
            ->query("SELECT * FROM alertas ORDER BY alerta_id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $rows]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// PUT – Actualizar alerta
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $in = json_decode(file_get_contents('php://input'), true);
    if (!isset($in['alerta_id'], $in['leida'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "UPDATE alertas
             SET leida = :leida
             WHERE alerta_id = :aid"
        );
        $stmt->execute([
            ':leida' => (int)$in['leida'],
            ':aid'   => (int)$in['alerta_id']
        ]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Alerta no encontrada o sin cambios']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// DELETE – Eliminar alerta
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str($_SERVER['QUERY_STRING'], $qs);
    if (empty($qs['alerta_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta alerta_id']);
        exit;
    }
    try {
        $stmt = $db->prepare("DELETE FROM alertas WHERE alerta_id = :aid");
        $stmt->execute([':aid' => (int)$qs['alerta_id']]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Alerta no encontrada']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// Métodos no permitidos
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;