<?php
header('Content-Type: application/json');
include 'conexion.php';

// POST – Crear registro de temperatura
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in = json_decode(file_get_contents('php://input'), true);
    if (!isset($in['lote_id'], $in['usuario_id'], $in['temperatura'], $in['tipo_medicion'], $in['fecha_medicion'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "INSERT INTO registro_temperatura
             (lote_id, usuario_id, temperatura, tipo_medicion, fecha_medicion)
             VALUES (:lid, :uid, :temp, :tipo, :fmed)"
        );
        $stmt->execute([
            ':lid'  => (int)$in['lote_id'],
            ':uid'  => (int)$in['usuario_id'],
            ':temp' => (float)$in['temperatura'],
            ':tipo' => $in['tipo_medicion'],
            ':fmed' => $in['fecha_medicion']
        ]);
        http_response_code(201);
        echo json_encode(['success' => true, 'reg_id' => (int)$db->lastInsertId()]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// GET – Listar registros de temperatura
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $rows = $db
            ->query("SELECT * FROM registro_temperatura ORDER BY temp_id ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => $rows]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// PUT – Actualizar registro de temperatura
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $in = json_decode(file_get_contents('php://input'), true);
    if (!isset($in['temp_id'], $in['lote_id'], $in['usuario_id'], $in['temperatura'], $in['tipo_medicion'], $in['fecha_medicion'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Faltan campos requeridos']);
        exit;
    }
    try {
        $stmt = $db->prepare(
            "UPDATE registro_temperatura SET
                lote_id = :lid,
                usuario_id = :uid,
                temperatura = :temp,
                tipo_medicion = :tipo,
                fecha_medicion = :fmed
             WHERE temp_id = :tid"
        );
        $stmt->execute([
            ':lid'  => (int)$in['lote_id'],
            ':uid'  => (int)$in['usuario_id'],
            ':temp' => (float)$in['temperatura'],
            ':tipo' => $in['tipo_medicion'],
            ':fmed' => $in['fecha_medicion'],
            ':tid'  => (int)$in['temp_id']
        ]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Registro no encontrado o sin cambios']);
        } else {
            echo json_encode(['success' => true]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// DELETE – Eliminar registro de temperatura
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str($_SERVER['QUERY_STRING'], $qs);
    if (empty($qs['temp_id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Falta temp_id']);
        exit;
    }
    try {
        $stmt = $db->prepare("DELETE FROM registro_temperatura WHERE temp_id = :tid");
        $stmt->execute([':tid' => (int)$qs['temp_id']]);
        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode(['error' => 'Registro no encontrado']);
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