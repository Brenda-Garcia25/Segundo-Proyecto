# Módulo de Autenticación – ALI-CONTROL v1.0

Este módulo contiene las reglas funcionales esenciales para la autenticación de usuarios dentro del sistema ALI-CONTROL. Garantiza seguridad, integridad de acceso y control sobre los intentos de ingreso al sistema.

| ID Regla  | Descripción                                                                                          | Ejemplo de aplicación                                       |
|-----------|-------------------------------------------------------------------------------------------------------|-------------------------------------------------------------|
| AUTH-007  | Cada dirección de correo electrónico debe estar asociada a un único usuario registrado en el sistema. | Restricción `UNIQUE` en el campo `email` de la tabla `usuarios` en SQLite. |
| AUTH-008  | Tras 3 intentos fallidos de inicio de sesión, la cuenta debe bloquearse durante 15 minutos.          | Contador de intentos fallidos + temporizador de desbloqueo automático.     |