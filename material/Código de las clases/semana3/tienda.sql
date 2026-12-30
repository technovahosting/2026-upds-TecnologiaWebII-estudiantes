-- Tienda Don Pepe: base de datos del inventario (Tecnología Web II, semana 3)
-- Ejecutar completo en phpMyAdmin (pestaña SQL) o con: mysql -u root -p < tienda.sql
-- Vuelve a crear las tablas desde cero: se pierden los datos que tenga.

CREATE DATABASE IF NOT EXISTS tienda
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda;

-- Se borran en orden inverso a las claves foráneas
DROP TABLE IF EXISTS movimientos;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS usuarios;
DROP TABLE IF EXISTS proveedores;
DROP TABLE IF EXISTS categorias;

CREATE TABLE categorias (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE proveedores (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nombre   VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE productos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  codigo       VARCHAR(20)   NOT NULL UNIQUE,
  nombre       VARCHAR(100)  NOT NULL,
  categoria_id INT           NOT NULL,
  proveedor_id INT           NULL,
  precio       DECIMAL(10,2) NOT NULL,
  stock        INT           NOT NULL DEFAULT 0,
  vence        DATE          NULL,
  CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id),
  CONSTRAINT fk_productos_proveedor FOREIGN KEY (proveedor_id) REFERENCES proveedores (id)
    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE usuarios (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(100) NOT NULL,
  usuario    VARCHAR(40)  NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL,
  rol        ENUM('administrador', 'vendedor', 'inventario') NOT NULL,
  activo     TINYINT(1)   NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE movimientos (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  tipo        ENUM('entrada', 'salida') NOT NULL,
  cantidad    INT NOT NULL,
  fecha       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usuario_id  INT NOT NULL,
  CONSTRAINT fk_movimientos_producto FOREIGN KEY (producto_id) REFERENCES productos (id),
  CONSTRAINT fk_movimientos_usuario  FOREIGN KEY (usuario_id)  REFERENCES usuarios (id)
) ENGINE=InnoDB;

-- Datos de prueba
INSERT INTO categorias (id, nombre) VALUES
  (1, 'Abarrotes'), (2, 'Bebidas'), (3, 'Lácteos'), (4, 'Limpieza'), (5, 'Panadería');

INSERT INTO proveedores (id, nombre, telefono) VALUES
  (1, 'Distribuidora El Trigal', '33456789'),
  (2, 'Lácteos La Pradera', '71234567'),
  (3, 'Importadora Oriente', '33512345');

INSERT INTO productos (id, codigo, nombre, categoria_id, proveedor_id, precio, stock, vence) VALUES
  (1,  'P001', 'Arroz 1 kg',               1, 1,  9.50, 40, '2027-12-31'),
  (2,  'P002', 'Azúcar 1 kg',              1, 1,  7.00, 35, NULL),
  (3,  'P003', 'Aceite 900 ml',            1, 1, 14.00, 18, '2027-09-30'),
  (4,  'P004', 'Fideo tallarín 400 g',     1, 1,  6.50, 25, '2027-06-30'),
  (5,  'P005', 'Gaseosa 2 L',              2, 3, 12.00, 30, '2027-04-15'),
  (6,  'P006', 'Agua sin gas 2 L',         2, 3,  6.00, 24, '2027-08-01'),
  (7,  'P007', 'Leche entera 1 L',         3, 2,  7.50, 20, '2027-01-28'),
  (8,  'P008', 'Yogur bebible 1 L',        3, 2, 13.00,  8, '2027-01-25'),
  (9,  'P009', 'Queso fresco 500 g',       3, 2, 25.00,  0, '2027-01-20'),
  (10, 'P010', 'Detergente en polvo 1 kg', 4, 3, 22.00, 12, NULL),
  (11, 'P011', 'Lavandina 1 L',            4, NULL, 8.00, 15, NULL),
  (12, 'P012', 'Pan de molde',             5, NULL, 15.00, 6, '2027-01-19');

-- Contraseñas de prueba (cámbielas en un sistema real):
--   admin      / Admin2027  (administrador)
--   vendedor   / Venta2027  (vendedor)
--   inventario / Stock2027  (inventario)
--   antiguo    / Inactivo2027 (usuario dado de baja: no puede ingresar)
-- Los hashes se generaron con password_hash($clave, PASSWORD_DEFAULT).
INSERT INTO usuarios (id, nombre, usuario, clave_hash, rol, activo) VALUES
  (1, 'Pedro Suárez',  'admin',      '$2y$10$B4mzNehquCTVUdVxXXeudOxdLb./f5553MklynG4/IFljoGTm7VUu', 'administrador', 1),
  (2, 'Ana Rojas',     'vendedor',   '$2y$10$ZlTPAxD/W5xkHwID/6yK7eEvLx0qF5.7nfd5C72BaTEQ3L/.qA9qy', 'vendedor',      1),
  (3, 'Carlos Vaca',   'inventario', '$2y$10$G5G1gKZ/2QENBpDzbRkdAOXmmHxSj2NYTCSjJHh0o9M/Dg543IcjS', 'inventario',    1),
  (4, 'Marta Antelo',  'antiguo',    '$2y$10$Rdprfm9MWanUuJ25gZAko.JZ7YzTYhJQav3AzUuHH91sn.EKdp8Vy', 'vendedor',      0);

INSERT INTO movimientos (producto_id, tipo, cantidad, fecha, usuario_id) VALUES
  (1,  'entrada', 50, '2027-01-04 08:30:00', 3),
  (2,  'entrada', 40, '2027-01-04 08:45:00', 3),
  (7,  'entrada', 30, '2027-01-05 09:00:00', 3),
  (1,  'salida',  10, '2027-01-06 18:20:00', 2),
  (5,  'entrada', 36, '2027-01-07 10:15:00', 1),
  (7,  'salida',  10, '2027-01-08 19:05:00', 2),
  (9,  'salida',   5, '2027-01-09 17:40:00', 2),
  (2,  'salida',   5, '2027-01-11 12:10:00', 2),
  (5,  'salida',   6, '2027-01-12 20:30:00', 2),
  (12, 'entrada', 10, '2027-01-13 07:50:00', 3),
  (12, 'salida',   4, '2027-01-14 16:00:00', 3);
