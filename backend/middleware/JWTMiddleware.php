<?php
require_once __DIR__ . '/../utils/JWTHelper.php';
require_once __DIR__ . '/../utils/ResponseHelper.php';

class JWTMiddleware {
  public static function requireToken(): object {
    $hdr = getallheaders()['Authorization'] ?? '';
    if (!preg_match('/^Bearer\s(\S+)/', $hdr, $m)) {
      ResponseHelper::json(401, ['error'=>'Token required']);
    }
    try {
      return JWTHelper::verify($m[1]);
    } catch (Exception $e) {
      ResponseHelper::json(401, ['error'=>$e->getMessage()]);
    }
  }
}