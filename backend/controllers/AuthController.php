<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../utils/JWTHelper.php';
require_once __DIR__ . '/../utils/ResponseHelper.php';

class AuthController {
  public static function login(): void {
    $in = json_decode(file_get_contents('php://input'), true);
    if (empty($in['correo']) || empty($in['password'])) {
      ResponseHelper::json(400, ['error'=>'Faltan campos']);
    }
    $db = DB::connection();
    $q  = $db->prepare(
      'SELECT usuario_id,nombre_usuario,correo,rol,password_hash
         FROM usuarios WHERE correo = :c'
    );
    $q->execute([':c'=>$in['correo']]);
    $u = $q->fetch();
    if (!$u || !password_verify($in['password'],$u['password_hash'])) {
      ResponseHelper::json(401, ['error'=>'Invalid credentials']);
    }
    $token = JWTHelper::sign(['sub'=>$u['usuario_id'],'role'=>$u['rol']]);
    ResponseHelper::json(200, [
      'success'    => true,
      'token'      => $token,
      'expires_in' => JWT_EXPIRE
    ]);
  }
}