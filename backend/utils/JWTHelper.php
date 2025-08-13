<?php
require_once __DIR__ . '/../config/jwt_config.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JWTHelper {
  public static function sign(array $payload): string {
    $payload['iat'] = time();
    $payload['exp'] = time() + JWT_EXPIRE;
    return JWT::encode($payload, JWT_SECRET, JWT_ALGO);
  }
  public static function verify(string $jwt): object {
    return JWT::decode($jwt, new Key(JWT_SECRET, JWT_ALGO));
  }
}