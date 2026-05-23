CREATE DATABASE IF NOT EXISTS sistema_sesion;
USE sistema_sesion;

DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    clave VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'vendedor'
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL
);


INSERT INTO usuarios (usuario, clave, rol) VALUES 
('admin', 'admin123', 'admin'),
('vendedor1', 'vendedor123', 'vendedor');

INSERT INTO productos (codigo, nombre, precio) VALUES 
('PROD-PS5', 'PlayStation 5 Pro', 799.99),
('PROD-NSW', 'Nintendo Switch 2', 399.99),
('PROD-RTX', 'Tarjeta Gráfica RTX 5080', 1199.50);

INSERT INTO clientes (cedula, nombre) VALUES 
('1712345678', 'Carlos Mendoza'),
('0987654321', 'Ana María Polo');