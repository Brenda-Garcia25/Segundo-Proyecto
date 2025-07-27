# Reglas de Negocio – ALI-CONTROL v1.0

Estas reglas rigen el comportamiento técnico y funcional del sistema de control de inventarios de alimentos crudos.

| ID Regla   | Descripción                                                                 | Aplicación Técnica                                 | Prioridad |
|------------|------------------------------------------------------------------------------|---------------------------------------------------|-----------|
| RBAC-001   | Solo usuarios con rol **Administrador** pueden eliminar productos o modificar precios. | Validación de permisos en backend y frontend.     | Alta      |
| DATA-002   | Todo producto registrado debe tener fecha de ingreso **anterior o igual** a la de caducidad. | Validación en formularios y lógica de base de datos. | Alta      |
| ALERT-003  | Las alertas de caducidad deben activarse automáticamente **72 horas antes** de su vencimiento. | Job (tarea programada) diario para revisión de fechas. | Media     |
| AUDIT-004  | Todas las operaciones CRUD deben registrar: **usuario, fecha/hora y tipo de acción**. | Triggers en base de datos y logs de auditoría.    | Alta      |
| SEC-005    | Las contraseñas deben tener al menos **8 caracteres, con mayúsculas, números y símbolos**. | Validación en frontend y encriptación con bcrypt.js. | Alta      |
| INV-006    | No se permitirán **cantidades negativas** en el inventario. | Validación numérica en formularios y backend.     | Alta      |