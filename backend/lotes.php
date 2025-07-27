<?php
header('Content-Type: application/json');
include 'conexion.php';

// POST → crear lote
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $in = json_decode(file_get_contents('php://input'), true);
  if (empty($in['producto_id']) || !isset($in['cantidad']) || empty($in['fecha_ingreso'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Faltan campos requeridos']);
    exit;
  }
  try {
    $stmt = $db->prepare(
      "INSERT INTO lotes (producto_id,cantidad,fecha_ingreso,fecha_vencimiento)
       VALUES (:pid,:cant,:fi,:fv)"
    );
    $stmt->execute([
      ':pid'=>$in['producto_id'],
      ':cant'=>$in['cantidad'],
      ':fi'=>$in['fecha_ingreso'],
      ':fv'=>$in['fecha_vencimiento'] ?? null
    ]);
    http_response_code(201);
    echo json_encode(['success'=>true,'lote_id'=>$db->lastInsertId()]);
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
  }
  exit;
}

// GET → listar lotes
if ($_SERVER['REQUEST_METHOD']==='GET') {
  try {
    $data = $db->query("SELECT * FROM lotes ORDER BY lote_id ASC")
               ->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success'=>true,'data'=>$data]);
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
  }
  exit;
}

// PUT → actualizar lote
if ($_SERVER['REQUEST_METHOD']==='PUT') {
  $in = json_decode(file_get_contents('php://input'), true);
  if (empty($in['lote_id'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Falta lote_id']);
    exit;
  }
  try {
    $stmt = $db->prepare(
      "UPDATE lotes SET producto_id=:pid,cantidad=:cant,
         fecha_ingreso=:fi,fecha_vencimiento=:fv
       WHERE lote_id=:lid"
    );
    $stmt->execute([
      ':pid'=>$in['producto_id']    ?? null,
      ':cant'=>$in['cantidad']      ?? null,
      ':fi'=>$in['fecha_ingreso']   ?? null,
      ':fv'=>$in['fecha_vencimiento']?? null,
      ':lid'=>$in['lote_id']
    ]);
    if ($stmt->rowCount()===0) {
      http_response_code(404);
      echo json_encode(['error'=>'Lote no encontrado']);
    } else {
      echo json_encode(['success'=>true]);
    }
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
  }
  exit;
}

// DELETE → eliminar lote
if ($_SERVER['REQUEST_METHOD']==='DELETE') {
  parse_str($_SERVER['QUERY_STRING'], $qs);
  if (empty($qs['lote_id'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Falta lote_id']);
    exit;
  }
  try {
    $stmt = $db->prepare("DELETE FROM lotes WHERE lote_id=:lid");
    $stmt->execute([':lid'=>$qs['lote_id']]);
    if ($stmt->rowCount()===0) {
      http_response_code(404);
      echo json_encode(['error'=>'Lote no encontrado']);
    } else {
      echo json_encode(['success'=>true]);
    }
  } catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>$e->getMessage()]);
  }
  exit;
}

http_response_code(405);
echo json_encode(['error'=>'Method not allowed']);
exit;