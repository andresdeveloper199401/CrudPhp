create database sistema_usuarios;
use sistema_usuarios;

create table usuarios(
 id INT AUTO_INCREMENT PRIMARY KEY,
    correo VARCHAR(100) UNIQUE,
    nombre_usuario VARCHAR(50) UNIQUE,
    contraseña VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

select * from usuarios;

