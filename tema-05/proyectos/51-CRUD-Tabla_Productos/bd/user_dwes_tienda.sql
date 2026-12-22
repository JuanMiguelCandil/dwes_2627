-- Active: 1796742977355@@127.0.0.1@3306@dwes_tienda
/*
    Permite la creación de un usuario con privilegios restringidos:
    Base de Datos: dwes_tienda
    Usuario: user_dwes
    Privilegios:
        - INSERT
        - UPDATE
        - DELETE
        - SELECT
        
*/
USE dwes_tienda;
CREATE USER 'user_dwes2'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON dwes_tienda.* TO 'user_dwes2'@'localhost';
flush privileges;

select * from mysql.user;