> Versión: 1.0  
> Sistema: Control de inventario de alimentos crudos  
> Herramienta utilizada: StarUML

---

## 🎯 Descripción General

El **Diagrama de Casos de Uso** modela las funcionalidades principales del sistema **ALI-CONTROL**, identificando a los actores involucrados y las interacciones que estos tienen con el sistema. Es útil para capturar los requerimientos funcionales desde la perspectiva del usuario final y del sistema automatizado.

---

## 👥 Actores Identificados

| Actor                  | Descripción                                                                 |
|------------------------|-----------------------------------------------------------------------------|
| **Administrador**      | Usuario con control total: gestión de usuarios, inventario y alertas        |
| **Operador de Inventario** | Usuario que registra y consulta productos, pero con permisos limitados    |
| **Sistema**            | Componente interno que ejecuta tareas automatizadas (como alertas)          |

---

## 🔍 Casos de Uso Principales

### 🎛️ Gestión de Usuarios

| Caso de Uso              | Relación      | Actor           |
|--------------------------|----------------|------------------|
| Iniciar Sesión           | Asociación     | Administrador    |
| Cerrar Sesión            | Asociación     | Administrador    |
| Registrar Usuario        | Asociación     | Administrador    |
| Modificar Usuario        | Asociación     | Administrador    |
| Eliminar Usuario         | Asociación     | Administrador    |
| Recuperar Contraseña     | Asociación     | Administrador    |
| Validar Datos de Usuario | <<include>>    | Interno          |
| Validar Correo Electrónico | <<include>>  | Interno          |

---

### 📦 Gestión de Inventario

| Caso de Uso                  | Relación      | Actor                 |
|------------------------------|----------------|------------------------|
| Registrar Producto           | Asociación     | Operador de Inventario |
| Modificar Producto           | Asociación     | Operador de Inventario |
| Eliminar Producto            | Asociación     | Operador de Inventario |
| Confirmar Eliminación        | <<extend>>     | Interno                |
| Validar Datos de Producto    | <<include>>    | Interno                |
| Validar Permisos de Administrador | <<extend>> | Interno                |
| Consultar Inventario         | Asociación     | Operador de Inventario |

---

### 🔔 Automatización del Sistema

| Caso de Uso                  | Relación    | Actor     |
|------------------------------|-------------|-----------|
| Generar Alerta de Caducidad | Asociación  | Sistema   |

---

## 🔗 Relaciones entre Casos

- `<<include>>` se usa para representar **comportamientos obligatorios internos**, como validaciones.
- `<<extend>>` se usa para **comportamientos opcionales o condicionales**, como confirmar antes de eliminar.

---

## 🖼️ Vista del Diagrama

![Diagrama de Casos de Uso – ALI-CONTROL](Diagrama_De_Casos_Ali_Control.png)

---

## 🧩 Conclusión

Este diagrama proporciona una visión clara de los procesos clave del sistema y de cómo interactúan los distintos actores. Es fundamental para validar los requerimientos funcionales y establecer los límites del sistema antes del diseño técnico.