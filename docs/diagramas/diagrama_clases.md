# 📘 Diagrama de Clases – ALI-CONTROL

> Versión: 1.0  
> Sistema: Control de inventario de alimentos crudos (carnes, proteínas, despensa)  
> Herramienta utilizada: StarUML  

---

## 🎯 Descripción General

El **Diagrama de Clases** representa la estructura lógica del sistema **ALI-CONTROL**, incluyendo las entidades principales, atributos, métodos y relaciones entre objetos. Este modelo sirve de base para el diseño técnico y la implementación del backend.

---

## 🧱 Clases Principales

### 1. `Rol`

| Atributo            | Tipo     | Descripción                          |
|---------------------|----------|--------------------------------------|
| `+id_rol`           | int      | Identificador único del rol          |
| `+nombre`           | String   | Nombre del rol (Administrador, etc.) |
| `+descripcion`      | String   | Descripción breve del rol            |

**Relaciones:**
- Un `rol` tiene muchos `usuarios` (`1 ↔ *`)

---

### 2. `Usuario`

| Atributo              | Tipo     | Descripción                          |
|-----------------------|----------|--------------------------------------|
| `+id_usuario`         | int      | ID único del usuario                 |
| `+id_rol`             | int      | FK al rol asignado                   |
| `+nombre_usuario`     | String   | Nombre del usuario                   |
| `+correo_electronico` | String   | Correo único                         |
| `+contraseña`         | String   | Clave encriptada                     |
| `+fecha_registro`     | Date     | Fecha de creación del usuario        |

**Métodos:**
- `registrarUsuario()`, `modificarUsuario()`, `eliminarUsuario()`, `recuperarContraseña()`

**Relaciones:**
- Un `usuario` pertenece a un `rol`
- Un `usuario` tiene muchos `productos`

---

### 3. `Producto`

| Atributo            | Tipo     | Descripción                          |
|---------------------|----------|--------------------------------------|
| `+id_producto`      | int      | ID del producto                      |
| `+usuario_id`       | int      | FK al usuario que lo registró        |
| `+nombre`           | String   | Nombre del producto                  |
| `+tipo`             | String   | Tipo (Carne, Pollo, etc.)            |
| `+cantidad`         | int      | Cantidad disponible                  |
| `+precio`           | double   | Precio del producto                  |
| `+fecha_ingreso`    | Date     | Fecha en que ingresó                 |
| `+fecha_caducidad`  | Date     | Fecha de vencimiento                 |

**Métodos:**
- `registrarProducto()`, `modificarProducto()`, `eliminarProducto()`

**Relaciones:**
- Un `producto` pertenece a un `usuario`
- Un `producto` puede tener muchas `alertas`

---

### 4. `AlertaProducto`

| Atributo              | Tipo     | Descripción                          |
|-----------------------|----------|--------------------------------------|
| `+id_alerta`          | int      | ID de la alerta                      |
| `+id_producto`        | int      | FK al producto relacionado           |
| `+mensaje`            | String   | Contenido del mensaje de alerta      |
| `+fecha_generacion`   | Date     | Fecha de creación de la alerta       |

**Métodos:**
- `registrarAlerta()`, `eliminarAlerta()`

**Relaciones:**
- Muchas `alertas` están relacionadas a un `producto`

---

## 🔗 Relaciones Entre Clases

| Clase Origen | Clase Destino   | Multiplicidad | Rol en UML         |
|--------------|------------------|----------------|---------------------|
| `Rol`        | `Usuario`         | 1 ↔ *          | `rol` / `usuarios`  |
| `Usuario`    | `Producto`        | 1 ↔ *          | `usuario` / `productos` |
| `Producto`   | `AlertaProducto`  | 1 ↔ *          | `producto` / `alertas`  |

---

## 🖼️ Vista del Diagrama

![Diagrama de Clases ALI-CONTROL](Diagrama_De_Clase_Ali_Control.png)

---

## 🧩 Conclusión

Este modelo de clases permite estructurar correctamente la base del sistema ALI-CONTROL, garantizando modularidad, escalabilidad y trazabilidad entre componentes del sistema.