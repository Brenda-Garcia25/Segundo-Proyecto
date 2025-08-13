<?php
/* Clave secreta de 32-bytes (genera con: openssl rand -hex 32) */
define('JWT_SECRET', 'c7e8d46aa87be2adbe74e77138e2c1e3c3033f67fef0bb1e9552c6ef5cc23a47');
define('JWT_ALGO',   'HS256');  // HMAC-SHA-256
define('JWT_EXPIRE', 3600);     // 1h  (ajusta si se requiere)