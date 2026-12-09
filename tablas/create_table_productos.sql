DROP TABLE IF EXISTS productos;
CREATE TABLE productos(
    id     INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    stock  INT NOT NULL,

    -- DATOS AUDITORIA --
    usuario_alta  VARCHAR(255),
    fecha_alta    DATETIME,
    ip_alta       CHAR(15),
    usuario_modi  VARCHAR(255),
    fecha_modi    DATETIME,
    ip_modi       CHAR(15)
);

INSERT INTO productos(nombre, precio, stock) VALUES
('Teclado', 19.90, 10),
('Ratón', 9.50, 25);
