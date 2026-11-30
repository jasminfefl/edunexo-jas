--Base de datos que se ingreso en MySql

CREATE DATABASE IF NOT EXISTS jaspro_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jaspro_db;

CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  telefono CHAR(10) NOT NULL UNIQUE,
  nombre VARCHAR(50) NOT NULL,
  apellido_paterno VARCHAR(50) NOT NULL,
  apellido_materno VARCHAR(50) NOT NULL,
  genero ENUM('F','M','Otro') NOT NULL,
  usuario VARCHAR(10) NOT NULL UNIQUE,      -- últimos 4 dígitos del teléfono
  correo VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin','teacher','student') NOT NULL DEFAULT 'student',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO usuarios (telefono,nombre,apellido_paterno,apellido_materno,genero,usuario,correo,password,level) VALUES
('7120000000','Administrador','JasPro','Sistema','Otro','0000','admin@jaspro.test','$2y$12$EDg9vb35zR3UfA1iXPkeVehywku1.7/0Q7EjWw.5DHXe0lbPmlcRu','admin'),
('7122779692','Jasmin','Felipe','Flores','F','9692','jasmin@jaspro.test','$2y$12$USMvsr1ViMD5cKSrU2D8F.66MIMQ2LYay6J6d2oXUQa9amXZgQjca','student'),
('7125550102','Mario','Pérez','Soto','M','0102','mario@jaspro.test','$2y$12$USMvsr1ViMD5cKSrU2D8F.66MIMQ2LYay6J6d2oXUQa9amXZgQjca','student'),
('7129990042','Laura','Méndez','Ruiz','F','0042','laura@jaspro.test','$2y$12$USMvsr1ViMD5cKSrU2D8F.66MIMQ2LYay6J6d2oXUQa9amXZgQjca','teacher'),
('7128880077','Carlos','Ramírez','Luna','M','0077','carlos@jaspro.test','$2y$12$USMvsr1ViMD5cKSrU2D8F.66MIMQ2LYay6J6d2oXUQa9amXZgQjca','teacher');