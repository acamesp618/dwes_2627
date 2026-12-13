-- Active: 1778599955546@@localhost@3306@dwes_tienda_pdo

/*
    Permite la creación de un usuario con privilegios restringidos:
    Base de Datos: dwes_tienda
    Privilegios:
        - INSERT
        - UPDATE
        - DELETE
        - SELECT
        
*/
USE dwes_tienda_pdo;
CREATE USER 'user_dwes_pdo'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda_pdo.* TO 'user_dwes_pdo'@'localhost';
flush privileges;

SELECT * FROM mysql.user;