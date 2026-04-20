CREATE DATABASE pollo_roberto;
USE pollo_roberto;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50),
    clave VARCHAR(100)
);

CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    correo VARCHAR(100),
    telefono VARCHAR(30),
    mensaje TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    precio DECIMAL(10,2),
    imagen VARCHAR(100)
);

INSERT INTO usuarios (usuario, clave) VALUES ('admin','1234');

INSERT INTO productos (nombre, precio, imagen) VALUES
('Pechuga', 5.00, 'pechuga.jpg'),
('Completo', 16.50, 'completo.jpg'),
('Mollejas', 2.50, 'Molleja.jpg'),
('Espalda', 2.70, 'espe.jpg'),
('Pollo entero', 12.00, 'pollo1.jpg'),
('Muslo Corto', 3.80, 'Corto.jpg'),
('Alas', 4.00, 'alas.jpg'),
('Cabeza', 0.70, 'cabeza.jpg'),
('Cuello', 1.80, 'cuello.jpg'),
('Hígado', 2.20, 'higado.jpg'),
('Pata', 1.50, 'pata.jpg'),
('Muslo', 3.50, 'muslo.jpg');

TRUNCATE TABLE productos;

SELECT * FROM productos;
SELECT * FROM mensajes ORDER BY fecha DESC;