-- Creamos un usuairo retringido para la base de datos tienda

CREATE USER 'user_dwes_tienda'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'dwes_tienda'@'localhost';
FLUSH PRIVILEGES;