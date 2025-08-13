<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/utils/ResponseHelper.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/ALI-CONTROL/backend/auth.php/login'
    && $_SERVER['REQUEST_METHOD'] === 'POST') {
  AuthController::login();
}

ResponseHelper::json(404, ['error'=>'Not found']);