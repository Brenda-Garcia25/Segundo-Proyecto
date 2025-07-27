-- 001_create_test_executions_table.sql
-- Crea la tabla de auditoría para casos de prueba (Módulo Usuarios)

USE ali_control;

CREATE TABLE IF NOT EXISTS test_executions (
  execution_id   INT AUTO_INCREMENT PRIMARY KEY,
  test_case_id   VARCHAR(50) NOT NULL,
  module         VARCHAR(50) NOT NULL,
  resultado      ENUM('Pass','Fail','Blocked') NOT NULL,
  tiempo_ms      INT,
  ejecutado_por  VARCHAR(100),
  fecha_ejec     DATETIME DEFAULT CURRENT_TIMESTAMP,
  comentarios    TEXT
);