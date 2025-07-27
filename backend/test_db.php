<?php
require 'conexion.php';
echo "=== TEST ALI-CONTROL ===\n";
echo "Tablas:\n";
$t=$db->query("SHOW TABLES");
while($r=$t->fetch(PDO::FETCH_NUM)){
  echo "- {$r[0]}\n";
}
echo "\nUsuarios:\n";
$u=$db->query("SELECT usuario_id,nombre_usuario,correo,rol FROM usuarios");
while($row=$u->fetch()){
  echo "{$row['usuario_id']}:{$row['nombre_usuario']} ({$row['correo']}) [{$row['rol']}]\n";
}
?>