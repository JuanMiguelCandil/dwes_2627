-- Active: 1796742977355@@127.0.0.1@3306@gesfultbol
/*
    Script: gesfultbol.sql
    Descripción: Base de datos de ejemplo para trabajar con relaciones 1:N y M:N.

        - Un jugador pertenece a un único equipo (1:N):
              jugadores.equipo_id -> equipos.id

        - Un jugador puede jugar en varias posiciones y una posición puede ser
          jugada por varios jugadores (M:N):
              jugadores <-> jugadores_posiciones <-> posiciones

    Al final se incluyen consultas para saber en qué posiciones puede jugar un futbolista.
*/

DROP DATABASE IF EXISTS gesfultbol;
CREATE DATABASE IF NOT EXISTS gesfultbol
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE gesfultbol;

-- Un jugador sólo puede pertenecer a un equipo (relación 1:N).
DROP TABLE IF EXISTS equipos;
CREATE TABLE IF NOT EXISTS equipos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80)  NOT NULL UNIQUE,
    ciudad      VARCHAR(80)  NOT NULL,
    pais        VARCHAR(60)  NOT NULL DEFAULT 'España',
    fundacion   YEAR         NULL,
    create_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Una posición puede ser jugada por muchos jugadores (la otra mitad de la relación M:N).
DROP TABLE IF EXISTS posiciones;
CREATE TABLE IF NOT EXISTS posiciones (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(50)  NOT NULL UNIQUE,
    descripcion  VARCHAR(150) NULL,
    create_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP TABLE IF EXISTS jugadores;
CREATE TABLE IF NOT EXISTS jugadores (
    id                   INT UNSIGNED  AUTO_INCREMENT PRIMARY KEY,
    nombre               VARCHAR(100) NOT NULL,
    pais                 VARCHAR(60)  NOT NULL,
    fecha_nacimiento     DATE         NOT NULL,
    valoracion           DECIMAL(3,1) NOT NULL CHECK (valoracion BETWEEN 0 AND 10),
    internacional        BOOLEAN      NOT NULL DEFAULT FALSE,
    dorsal               TINYINT UNSIGNED NULL CHECK (dorsal BETWEEN 1 AND 99),
    altura_cm            SMALLINT UNSIGNED NULL CHECK (altura_cm BETWEEN 140 AND 220),
    pie_habil            ENUM('derecho', 'izquierdo', 'ambos') NOT NULL DEFAULT 'derecho',
    valor_mercado_millones DECIMAL(8,2) NOT NULL DEFAULT 0 CHECK (valor_mercado_millones >= 0),
    equipo_id            INT UNSIGNED  NOT NULL,
    create_at            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at            TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_jugadores_equipo (equipo_id),
    FOREIGN KEY (equipo_id) REFERENCES equipos (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Tabla de unión de la relación M:N entre jugadores y posiciones.
-- es_principal permite indicar cuál es la posición habitual del jugador.
DROP TABLE IF EXISTS jugadores_posiciones;
CREATE TABLE IF NOT EXISTS jugadores_posiciones (
    jugador_id    INT UNSIGNED NOT NULL,
    posicion_id   INT UNSIGNED NOT NULL,
    es_principal  BOOLEAN      NOT NULL DEFAULT FALSE,
    create_at     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (jugador_id, posicion_id),
    KEY idx_jugadores_posiciones_posicion (posicion_id),
    FOREIGN KEY (jugador_id) REFERENCES jugadores (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (posicion_id) REFERENCES posiciones (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Datos iniciales
INSERT INTO equipos (nombre, ciudad, pais, fundacion) VALUES
  ('Real Madrid',       'Madrid',    'España', 1902),
  ('FC Barcelona',      'Barcelona', 'España', 1899),
  ('Atlético de Madrid', 'Madrid',   'España', 1903),
  ('Sevilla FC',        'Sevilla',   'España', 1890);

INSERT INTO posiciones (nombre, descripcion) VALUES
  ('Portero',           'Última línea de defensa'),
  ('Defensa central',   'Defensa en el centro del campo'),
  ('Lateral derecho',   'Defensa de la banda derecha'),
  ('Lateral izquierdo', 'Defensa de la banda izquierda'),
  ('Centrocampista',    'Jugador de enlace entre defensa y ataque'),
  ('Extremo derecho',   'Atacante por la banda derecha'),
  ('Extremo izquierdo', 'Atacante por la banda izquierda'),
  ('Delantero centro',  'Jugador más adelantado');

INSERT INTO jugadores
    (nombre, pais, fecha_nacimiento, valoracion, internacional, dorsal, altura_cm, pie_habil, valor_mercado_millones, equipo_id)
VALUES
  ('Álvaro Martín',   'España',    '1998-03-14', 8.5, TRUE,  7,  182, 'derecho',   45.00, 1),
  ('Diego Ruiz',      'Argentina', '1996-07-21', 9.1, TRUE, 10,  178, 'izquierdo', 80.00, 1),
  ('Marc Soler',      'España',    '2000-01-09', 7.2, FALSE, 4,  185, 'derecho',   12.50, 2),
  ('Ibrahim Diallo',  'Senegal',   '1995-11-30', 8.0, TRUE,  9,  190, 'derecho',   35.00, 2),
  ('Sergio Navarro',  'España',    '1999-05-02', 6.8, FALSE, 5,  180, 'ambos',      6.00, 3),
  ('Luca Rossi',      'Italia',    '1997-09-17', 8.8, TRUE, 11,  176, 'derecho',   55.00, 3),
  ('Pablo Heredia',   'España',    '2001-02-25', 7.5, FALSE, 1,  188, 'derecho',    9.00, 4),
  ('Nicolás Vega',    'Uruguay',   '1994-12-05', 8.3, TRUE,  8,  183, 'izquierdo', 28.00, 4);

INSERT INTO jugadores_posiciones (jugador_id, posicion_id, es_principal) VALUES
  (1, 2, TRUE),  (1, 3, FALSE),
  (2, 8, TRUE),  (2, 6, FALSE),
  (3, 5, TRUE),  (3, 4, FALSE),
  (4, 5, TRUE),  (4, 8, FALSE),
  (5, 4, TRUE),  (5, 7, FALSE),
  (6, 6, TRUE),  (6, 8, FALSE), (6, 5, FALSE),
  (7, 1, TRUE),
  (8, 7, TRUE),  (8, 8, FALSE);

-- Consultas de ejemplo: posiciones que puede jugar cada futbolista.
SELECT
    j.id,
    j.nombre      AS jugador,
    e.nombre      AS equipo,
    j.pais,
    GROUP_CONCAT(p.nombre ORDER BY jp.es_principal DESC, p.nombre SEPARATOR ', ') AS posiciones
FROM jugadores j
INNER JOIN equipos e ON j.equipo_id = e.id
LEFT JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
LEFT JOIN posiciones p ON jp.posicion_id = p.id
GROUP BY j.id, j.nombre, e.nombre, j.pais
ORDER BY j.id;

-- Usuario restringido
USE gesfultbol;
DROP USER IF EXISTS 'user_gesfutbol'@'localhost';
CREATE USER 'user_gesfutbol'@'localhost' IDENTIFIED BY '123456';
GRANT SELECT, INSERT, UPDATE, DELETE ON gesfultbol.* TO 'user_gesfutbol'@'localhost';
FLUSH PRIVILEGES;

-- Posiciones de un jugador concreto (por id), indicando si es la principal.
SELECT
    j.nombre AS jugador,
    p.nombre AS posicion,
    IF(jp.es_principal, 'principal', 'secundaria') AS tipo
FROM jugadores j
INNER JOIN jugadores_posiciones jp ON j.id = jp.jugador_id
INNER JOIN posiciones p ON p.id = jp.posicion_id
WHERE j.id = 2
ORDER BY jp.es_principal DESC, p.nombre;

-- Jugadores que pueden jugar en una posición concreta.
SELECT
    p.nombre AS posicion,
    j.nombre AS jugador,
    e.nombre AS equipo,
    j.valoracion
FROM posiciones p
INNER JOIN jugadores_posiciones jp ON p.id = jp.posicion_id
INNER JOIN jugadores j ON j.id = jp.jugador_id
INNER JOIN equipos e ON e.id = j.equipo_id
WHERE p.nombre = 'Delantero centro'
ORDER BY j.valoracion DESC;