# Módulo de Inventario – ALI-CONTROL v1.0

Este módulo contiene reglas funcionales clave para la gestión segura, organizada y trazable del inventario de alimentos crudos dentro del sistema ALI-CONTROL.

| ID Regla | Descripción                                                                                       | Ejemplo de aplicación                                      |
|----------|---------------------------------------------------------------------------------------------------|------------------------------------------------------------|
| INV-009  | Al eliminar un proveedor, todos los productos asociados deben quedar marcados como "Sin proveedor".| Uso de `ON DELETE SET NULL` en la clave foránea `id_proveedor` en la tabla `productos`. |
| INV-010  | Solo los usuarios con rol **Administrador** o **Auditor** pueden generar reportes de inventario.   | Validación de rol mediante sistema de control de acceso (RBAC).                          |