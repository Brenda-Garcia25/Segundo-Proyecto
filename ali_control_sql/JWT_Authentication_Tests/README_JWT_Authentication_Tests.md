# ALI-CONTROL - Sistema de Control de Inventario

## Descripción

Sistema de control de inventario para restaurantes pequeños en Colombia, con funcionalidades de gestión de productos, lotes, movimientos de inventario, registro de temperatura (≤ 4°C según normativa colombiana) y sistema de alertas.

## Estructura del Proyecto

### /backend
Código PHP del servidor con arquitectura MVC
- `config/`: Configuraciones (base de datos, JWT)
- `controllers/`: Controladores de lógica de negocio
- `middleware/`: Middlewares de autenticación y autorización
- `utils/`: Utilidades y helpers

### /sql-scripts
Scripts SQL organizados por función:
- `00-structure/`: Scripts de creación de tablas
- `01-data/`: Scripts de inserción de datos de prueba
  - `JWT_Authentication_Tests/`: Scripts de auditoría para casos de prueba JWT
- `02-procedures/`: Stored procedures (futuro)
- `03-backups/`: Respaldos automáticos

### /postman
Colecciones y configuraciones para testing de API:
- `collections/`: Colecciones de API (ALI_CONTROL_AUTH)
- `environments/`: Configuraciones de entorno
- `reports/`: Reportes de Newman

### /qa-testing
Archivos de control de calidad:
- `excel-reports/`: Plantillas de casos de prueba (ALI_CONTROL_TEST_CASES_AUTH.xlsx)
- `evidence/`: Capturas y evidencias
-