CREATE DATABASE IF NOT EXISTS tutorias_caso07 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tutorias_caso07;
CREATE TABLE usuario (
    id INT PRIMARY KEY,
    cuenta VARCHAR(30) NOT NULL UNIQUE,
    nombre VARCHAR(80) NOT NULL,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('tutor','estudiante') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE estudiante (
    id VARCHAR(10) PRIMARY KEY,
    usuario_id INT NOT NULL UNIQUE,
    FOREIGN KEY (usuario_id) REFERENCES usuario(id)
) ENGINE=InnoDB;
CREATE TABLE sesion_tutoria (
    id VARCHAR(10) PRIMARY KEY,
    tutor_id INT NOT NULL,
    tema VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    abierta BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (tutor_id) REFERENCES usuario(id)
) ENGINE=InnoDB;
CREATE TABLE participacion (
    sesion_id VARCHAR(10) NOT NULL,
    estudiante_id VARCHAR(10) NOT NULL,
    presente BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (sesion_id, estudiante_id),
    FOREIGN KEY (sesion_id) REFERENCES sesion_tutoria(id),
    FOREIGN KEY (estudiante_id) REFERENCES estudiante(id)
) ENGINE=InnoDB;
