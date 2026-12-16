DROP DATABASE IF EXISTS dwes_recetas;
CREATE DATABASE IF NOT EXISTS dwes_recetas
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE dwes_recetas;

-- Una receta sólo puede pertenecer a una categoría (1:N).
DROP TABLE IF EXISTS categorias;
CREATE TABLE categorias (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(50)  NOT NULL UNIQUE,
    create_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Una receta puede tener varios ingredientes y un ingrediente puede estar en varias recetas (M:N).
DROP TABLE IF EXISTS ingredientes;
CREATE TABLE ingredientes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(80)  NOT NULL UNIQUE,
    create_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP TABLE IF EXISTS recetas;
CREATE TABLE recetas (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo           VARCHAR(120) NOT NULL,
    descripcion      TEXT         NULL,
    tiempo_minutos   SMALLINT UNSIGNED NOT NULL CHECK (tiempo_minutos > 0),
    raciones         TINYINT UNSIGNED  NOT NULL DEFAULT 1 CHECK (raciones >= 1),
    dificultad       ENUM('facil','media','dificil') NOT NULL DEFAULT 'facil',
    categoria_id     INT UNSIGNED NOT NULL,
    create_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    update_at        TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_recetas_categoria (categoria_id),
    FOREIGN KEY (categoria_id) REFERENCES categorias (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

DROP TABLE IF EXISTS recetas_ingredientes;
CREATE TABLE recetas_ingredientes (
    receta_id      INT UNSIGNED NOT NULL,
    ingrediente_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (receta_id, ingrediente_id),
    KEY idx_recetas_ingredientes_ingrediente (ingrediente_id),
    FOREIGN KEY (receta_id) REFERENCES recetas (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    FOREIGN KEY (ingrediente_id) REFERENCES ingredientes (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Datos iniciales
INSERT INTO categorias (nombre) VALUES
 ('Entrantes'), ('Platos principales'), ('Postres');

INSERT INTO ingredientes (nombre) VALUES
 ('Huevo'), ('Patata'), ('Cebolla'), ('Harina'), ('Azúcar'),
 ('Leche'), ('Arroz'), ('Pollo'), ('Tomate'), ('Aceite de oliva');

INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id) VALUES
 ('Tortilla de patatas', 'Clásica tortilla española con cebolla',  40, 4, 'media',  1),
 ('Gazpacho',            'Sopa fría de tomate',                    15, 4, 'facil',  1),
 ('Arroz con pollo',     'Arroz al horno con pollo y tomate',      60, 4, 'media',  2),
 ('Flan de huevo',       'Postre casero con caramelo',             75, 6, 'dificil',3),
 ('Natillas',            'Natillas caseras con leche y huevo',     30, 4, 'facil',  3);

INSERT INTO recetas_ingredientes (receta_id, ingrediente_id) VALUES
 (1, 1), (1, 2), (1, 3), (1, 10),
 (2, 9), (2, 10),
 (3, 7), (3, 8), (3, 9), (3, 10),
 (4, 1), (4, 5), (4, 6),
 (5, 1), (5, 5), (5, 6);
