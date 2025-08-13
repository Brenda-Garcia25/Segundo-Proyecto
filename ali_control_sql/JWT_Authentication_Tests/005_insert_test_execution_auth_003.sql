-- ============================================================================
-- Script: 005_insert_test_execution_auth_003.sql
-- Propósito: Registrar ejecución del caso ALI-TC-AUTH-003
-- Descripción: Acceso sin token de autorización a endpoint protegido
-- Autor: QA Team ALI-CONTROL
-- Fecha: 2025-07-29
-- Módulo: Autenticación JWT
-- ============================================================================

USE ali_control;

-- Insertar registro de ejecución del test case
INSERT INTO test_executions
  (test_case_id, module, resultado, tiempo_ms, ejecutado_por, comentarios)
VALUES
  ('ALI-TC-AUTH-003', 
   'Autenticacion', 
   'Pass', 
   250, 
   'QA_Team',
   'Petición GET a /productos sin header Authorization devolvió HTTP 401 Unauthorized según lo esperado. Middleware JWTMiddleware funcionando correctamente.');

-- Verificar inserción exitosa
SELECT 
    execution_id,
    test_case_id,
    module,
    resultado,
    tiempo_ms,
    ejecutado_por,
    fecha_ejec,
    comentarios
FROM test_executions 
WHERE test_case_id = 'ALI-TC-AUTH-003' 
ORDER BY fecha_ejec DESC 
LIMIT 1;

-- Estadísticas de casos de autenticación
SELECT 
    module,
    resultado,
    COUNT(*) as total_casos,
    AVG(tiempo_ms) as tiempo_promedio_ms
FROM test_executions 
WHERE test_case_id LIKE 'ALI-TC-AUTH-%'
GROUP BY module, resultado
ORDER BY module, resultado;