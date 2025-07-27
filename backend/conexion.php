<?php
$host='127.0.0.1'; $port='3307'; $dbname='ali_control';
$user='root'; $pass='AliControl2025*';
try {
  $db=new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8",
              $user,$pass);
  $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
  $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
} catch(PDOException $e) {
  http_response_code(500);
  echo json_encode(['error'=>'Conexión fallida: '.$e->getMessage()]);
  exit;
}
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET,POST,PUT,DELETE,OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if($_SERVER['REQUEST_METHOD']==='OPTIONS'){http_response_code(200);exit;}
?>