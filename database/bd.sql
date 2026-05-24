
CREATE DATABASE IF NOT EXISTS portafolio 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE portafolio;

DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    es_admin TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


INSERT INTO usuarios (usuario, password_hash, es_admin) VALUES (
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    1
);


DROP TABLE IF EXISTS proyectos;
CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    imagen VARCHAR(255) NULL,
    demo VARCHAR(255) NULL,
    github VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO proyectos (titulo, descripcion, imagen, demo, github) VALUES
('Portafolio Web', 'Sitio web profesional autoadministrable con PHP y MySQL', 'https://demo.com/assets/img/portafolio.png', 'https://demo.com', 'https://github.com/tuusuario/portafolio'),
('API REST', 'API RESTful con PHP y MySQL para consumo de datos', 'https://demo.com/assets/img/api.png', 'https://api.demo.com', 'https://github.com/tuusuario/api');


DROP TABLE IF EXISTS habilidades;
CREATE TABLE habilidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tecnologia VARCHAR(50) NOT NULL,
    nivel INT NOT NULL DEFAULT 0,
    icono VARCHAR(10) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO habilidades (tecnologia, nivel, icono) VALUES
('HTML', 90, '⟡'),
('CSS', 85, '◈'),
('JavaScript', 80, 'JS'),
('PHP', 75, 'PHP'),
('MySQL', 70, 'DB'),
('Bootstrap', 78, 'BS'),
('GitHub', 75, 'GH'),
('IA aplicada', 65, 'AI');


DROP TABLE IF EXISTS mensajes;
CREATE TABLE mensajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    asunto VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    leido TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


SELECT '✅ Base de datos creada correctamente' as status;
SELECT 'usuarios:' as tabla, COUNT(*) as registros FROM usuarios
UNION ALL
SELECT 'proyectos:', COUNT(*) FROM proyectos
UNION ALL
SELECT 'habilidades:', COUNT(*) FROM habilidades
UNION ALL
SELECT 'mensajes:', COUNT(*) FROM mensajes;