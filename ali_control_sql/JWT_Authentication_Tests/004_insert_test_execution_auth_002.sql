-- 004_insert_test_execution_auth_002.sql
-- Inserta la ejecución del caso ALI-TC-AUTH-002 (Login con credenciales inválidas)
-- Fecha: 2025-07-29
-- Ejecutado por: QA Team

USE ali_control;

INSERT INTO test_executions
  (test_case_id, module, resultado, tiempo_ms, ejecutado_por, comentarios)
VALUES
  ('ALI-TC-AUTH-002', 'Autenticacion', 'Pass', 485, 'QA_Team',
   'Se envió password incorrecta, API respondió 401 Unauthorized según esperado');

-- Verificación del registro insertado
SELECT * FROM test_executions 
WHERE test_case_id = 'ALI-TC-AUTH-002' 
ORDER BY fecha_ejec DESC
LIMIT 1;