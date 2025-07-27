-- 003_insert_test_execution_usu_002.sql
-- Inserta ejecución del caso ALI-TC-USU-002 (Login Admin)

USE ali_control;

INSERT INTO test_executions
  (test_case_id, module, resultado, tiempo_ms, ejecutado_por, comentarios)
VALUES
  (
    'ALI-TC-USU-002',
    'Usuarios',
    'Pass',
    150,
    'Brenda Indira',
    'Login Administrador: token JWT recibido sin exponer contraseña'
  );