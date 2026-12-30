-- Base de datos de la Tienda Don Pepe (guías prácticas de Tecnología Web II).
-- Cuidado: borra la base «tienda» si ya existe y la vuelve a crear con datos de ejemplo.
-- Los nombres de productos y proveedores son ficticios.

DROP DATABASE IF EXISTS tienda;
CREATE DATABASE tienda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda;

CREATE TABLE categorias (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL UNIQUE
);

CREATE TABLE proveedores (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  nombre   VARCHAR(80) NOT NULL,
  telefono VARCHAR(20) NULL
);

CREATE TABLE productos (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  codigo       VARCHAR(20)  NOT NULL UNIQUE,
  nombre       VARCHAR(100) NOT NULL,
  categoria_id INT NOT NULL,
  proveedor_id INT NULL,
  precio       DECIMAL(10,2) NOT NULL,
  stock        INT NOT NULL DEFAULT 0,
  vence        DATE NULL,
  CONSTRAINT fk_prod_cat  FOREIGN KEY (categoria_id) REFERENCES categorias(id),
  CONSTRAINT fk_prod_prov FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);

CREATE TABLE usuarios (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  nombre     VARCHAR(80)  NOT NULL,
  usuario    VARCHAR(30)  NOT NULL UNIQUE,
  clave_hash VARCHAR(255) NOT NULL,
  rol        ENUM('administrador','vendedor','inventario') NOT NULL,
  activo     TINYINT NOT NULL DEFAULT 1
);

CREATE TABLE movimientos (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  producto_id INT NOT NULL,
  tipo        ENUM('entrada','salida') NOT NULL,
  cantidad    INT NOT NULL,
  fecha       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usuario_id  INT NOT NULL,
  CONSTRAINT fk_mov_prod FOREIGN KEY (producto_id) REFERENCES productos(id),
  CONSTRAINT fk_mov_usu  FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)
);

INSERT INTO categorias (nombre) VALUES ('Abarrotes'), ('Bebidas'), ('Lácteos'), ('Limpieza');

INSERT INTO proveedores (nombre, telefono) VALUES
  ('Distribuidora El Trébol', '70000001'),
  ('Lácteos del Oriente', '70000002');

INSERT INTO productos (codigo, nombre, categoria_id, proveedor_id, precio, stock, vence) VALUES
  ('ABA-001', 'Arroz grano largo 1 kg',  1, 1,  9.50, 40, NULL),
  ('ABA-002', 'Aceite vegetal 900 ml',   1, 1, 16.00, 25, NULL),
  ('BEB-001', 'Refresco de naranja 2 L', 2, 1, 12.00, 30, '2027-06-30'),
  ('LAC-001', 'Leche entera 1 L',        3, 2,  7.50, 18, '2027-01-20'),
  ('LIM-001', 'Detergente en polvo 1 kg',4, NULL, 22.00, 12, NULL);
