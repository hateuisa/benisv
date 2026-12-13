CREATE DATABASE IF NOT EXISTS beni_bd CHARACTER SET utf8mb4;
USE beni_bd;
CREATE TABLE IF NOT EXISTS categorias (
 id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), slug VARCHAR(100) UNIQUE,
 descripcion TEXT, imagen VARCHAR(255), activo BOOLEAN DEFAULT TRUE, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT IGNORE INTO categorias (nombre,slug,descripcion) VALUES
('Pastelería','pasteleria','Postres que endulzan tus días.'),
('Panadería','panaderia','Pan artesanal recién horneado.'),
('Bebidas','bebidas','Frías o calientes, siempre llenas de sabor.');
