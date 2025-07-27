# Modelo Relacional de la Base de Datos – ALI-CONTROL

**Versión:** 1.0  
**Fecha:** [dd/mm/aaaa]  
**Autor:** Brenda  

---

## 🖼️ Diagrama Entidad-Relación

![Diagrama ER – ALI-CONTROL](Diagrama_ER_Ali_Control.png)

Este diagrama representa las relaciones entre las tablas clave del sistema ALI-CONTROL, enfocadas en la gestión de productos, usuarios y alertas automáticas.

---

## 🧱 Tablas Principales

### 1. `Rol`

| Columna       | Tipo de Dato  | Clave       |
|---------------|----------------|-------------|
| id_rol        | INT            | PRIMARY KEY |
| nombre_rol    | VARCHAR(45)    | UNIQUE      |
| descripcion   | TEXT           |             |

---

### 2. `Usuario`

| Columna            | Tipo de Dato    | Clave       |
|--------------------|------------------|-------------|
| id_usuario         | INT              | PRIMARY KEY |
| nombre_usuario     | VARCHAR(50)      |             |
| correo_electronico | VARCHAR(100)     | UNIQUE      |
| contrasena         | VARCHAR(255)     |             |
| rol_id             | INT              | FOREIGN KEY |
| fecha_registro     | DATETIME         |             |

🔗 **Relación:**  
`fk_usuario_rol`  
- Referenced Table: `Rol`  
- Column: `rol_id` → `id_rol`  
- On Update: `CASCADE`  
- On Delete: `RESTRICT`

---

### 3. `Producto`

| Columna         | Tipo de Dato     | Clave       |
|------------------|------------------|-------------|
| id_producto      | INT              | PRIMARY KEY |
| nombre           | VARCHAR(100)     |             |
| tipo             | VARCHAR(50)      |             |
| cantidad         | INT              |             |
| precio           | DECIMAL(10,2)    |             |
| fecha_ingreso    | DATE             |             |
| fecha_caducidad  | DATE             |             |
| id_usuario       | INT              | FOREIGN KEY |

🔗 **Relación:**  
`fk_producto_usuario`  
- Referenced Table: `Usuario`  
- Column: `id_usuario` → `id_usuario`  
- On Update: `CASCADE`  
- On Delete: `SET NULL`

---

### 4. `Alerta_Producto`

| Columna       | Tipo de Dato  | Clave       |
|----------------|----------------|-------------|
| id_alerta      | INT            | PRIMARY KEY |
| fecha_alerta   | DATETIME       |             |
| mensaje        | TEXT           |             |
| id_producto    | INT            | FOREIGN KEY |

🔗 **Relación:**  
`fk_alerta_producto`  
- Referenced Table: `Producto`  
- Column: `id_producto` → `id_producto`  
- On Update: `CASCADE`  
- On Delete: `CASCADE`

---

## 🔁 Resumen de Relaciones

| Tabla Base       | Foreign Key           | Referencia         | On Update | On Delete |
|------------------|------------------------|---------------------|-----------|-----------|
| `Usuario`        | `fk_usuario_rol`       | `Rol(id_rol)`       | CASCADE   | RESTRICT  |
| `Producto`       | `fk_producto_usuario`  | `Usuario(id_usuario)` | CASCADE | SET NULL  |
| `Alerta_Producto`| `fk_alerta_producto`   | `Producto(id_producto)` | CASCADE | CASCADE   |

---

## 💡 Notas Técnicas

- Todos los `id_...` son enteros autoincrementales.
- El campo `precio` en `Producto` se define como `DECIMAL(10,2)` para mantener precisión monetaria.
- Las relaciones están alineadas con los flujos de autenticación, trazabilidad y caducidad del sistema.
- El uso de `SET NULL` permite mantener productos existentes sin eliminar su histórico cuando se elimina un usuario.

---

**Fin del documento – modelo_relacional.md**
