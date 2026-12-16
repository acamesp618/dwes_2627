USE dwes_recetas;
DROP USER IF EXISTS 'user_dwes_recetas'@'localhost';
CREATE USER 'user_dwes_recetas'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_recetas.* TO 'user_dwes_recetas'@'localhost';
FLUSH PRIVILEGES;
