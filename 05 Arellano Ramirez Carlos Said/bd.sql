CREATE DATABASE IF NOT EXISTS recuperacion;
USE recuperacion;

CREATE TABLE IF NOT EXISTS registros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    semestre VARCHAR(100) NOT NULL,
    experiencia TEXT,
    proximo_anio VARCHAR(150),
    creado_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);