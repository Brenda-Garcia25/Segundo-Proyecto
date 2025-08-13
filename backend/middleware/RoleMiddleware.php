<?php
require_once __DIR__ . '/JWTMiddleware.php';

class RoleMiddleware {
  public static function require(string ...$roles): object {
    $payload = JWTMiddleware::requireToken();
    if (!in_array($payload->role, $roles, true)) {
      ResponseHelper::json(
        403,
        ['error'=>'Insufficient privileges','required_roles'=>$roles]
      );
    }
    return $payload;  // devuelve datos del usuario autenticado
  }
}