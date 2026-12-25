-- Para que las tildes se guarden bien al importar el archivo
SET NAMES utf8mb4;

CREATE TABLE equipos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    tipo ENUM('Ordenador', 'Servidor', 'Monitor', 'Impresora', 'Red') NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    disponible ENUM('SI', 'NO') NOT NULL DEFAULT 'SI'
) ENGINE=InnoDB;

INSERT INTO equipos (nombre, tipo, precio, disponible) VALUES
('Portátil Lenovo ThinkPad E14', 'Ordenador', 749.99, 'SI'),
('Portátil HP ProBook 450', 'Ordenador', 829.00, 'NO'),
('Sobremesa Dell OptiPlex 7010', 'Ordenador', 689.50, 'SI'),
('Servidor Dell PowerEdge T150', 'Servidor', 1249.00, 'SI'),
('Servidor HPE ProLiant MicroServer', 'Servidor', 899.95, 'NO'),
('Monitor Samsung 27 pulgadas', 'Monitor', 159.99, 'SI'),
('Monitor LG UltraWide 29 pulgadas', 'Monitor', 219.00, 'SI'),
('Impresora HP LaserJet M110w', 'Impresora', 119.90, 'SI'),
('Impresora Brother HL-L2350DW', 'Impresora', 139.00, 'NO'),
('Switch TP-Link de 24 puertos', 'Red', 94.99, 'SI'),
('Router MikroTik hEX', 'Red', 59.95, 'SI'),
('Punto de acceso Ubiquiti U6 Lite', 'Red', 109.00, 'SI');

CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Las contraseñas se guardan hasheadas. La de los usuarios de prueba está en el README
INSERT INTO usuarios (email, password) VALUES
('admin@ejemplo.com', '$2y$10$TeXpYlosHdJcILeMsquf9uFYV9VCDKmf7ZaV9L.JpbDaywjyYWwVO'),
('tecnico@ejemplo.com', '$2y$10$TeXpYlosHdJcILeMsquf9uFYV9VCDKmf7ZaV9L.JpbDaywjyYWwVO');
