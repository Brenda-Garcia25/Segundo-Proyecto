-- 002_insert_test_execution_usu_001.sql
-- Inserta ejecución del caso ALI-TC-USU-001 (Registrar Admin)

USE ali_control;

INSERT INTO test_executions
  (test_case_id, module, resultado, tiempo_ms, ejecutado_por, comentarios)
VALUES
  (
    'ALI-TC-USU-001',
    'Usuarios',
    'Pass',
    120,
    'Brenda Indira',
    'Registro de usuario Administrador exitoso con contraseña oculta'
  );