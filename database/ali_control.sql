USE ali_control;

CREATE TABLE Rol (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre_rol VARCHAR(45) UNIQUE,
  descripcion TEXT
);

CREATE TABLE Usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre_usuario VARCHAR(50),
  correo_electronico VARCHAR(100) UNIQUE,
  contrasena VARCHAR(255),
  rol_id INT,
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (rol_id) REFERENCES Rol(id_rol)
);

CREATE TABLE Producto (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100),
  tipo VARCHAR(50),
  cantidad INT,
  precio DECIMAL(10,2),
  fecha_ingreso DATE,
  fecha_caducidad DATE,
  usuario_id INT,
  FOREIGN KEY (usuario_id) REFERENCES Usuario(id_usuario)
);

CREATE TABLE Alerta_Producto (
  id_alerta INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT,
  fecha_alerta DATETIME,
  mensaje TEXT,
  FOREIGN KEY (producto_id) REFERENCES Producto(id_producto)
);
