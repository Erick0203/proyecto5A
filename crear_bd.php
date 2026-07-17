<?php
require_once 'conexion.php';

$sql_estudiantes = "CREATE TABLE IF NOT EXISTS estudiantes (
    id INT NOT NULL AUTO_INCREMENT,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    fecha_nacimiento DATE NULL,
    curso VARCHAR(50) NOT NULL,
    paralelo VARCHAR(10) NULL,
    telefono VARCHAR(20) NULL,
    email VARCHAR(100) NULL,
    direccion VARCHAR(255) NULL,
    representante VARCHAR(150) NULL,
    estado VARCHAR(20) DEFAULT 'Activo',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
)";

$sql_calificaciones = "CREATE TABLE IF NOT EXISTS calificaciones (
    id INT NOT NULL AUTO_INCREMENT,
    estudiante_id INT NOT NULL,
    materia VARCHAR(100) NOT NULL,
    parcial1 DECIMAL(5,2) DEFAULT 0,
    parcial2 DECIMAL(5,2) DEFAULT 0,
    final DECIMAL(5,2) DEFAULT 0,
    promedio DECIMAL(5,2) DEFAULT 0,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (estudiante_id) REFERENCES estudiantes(id) ON DELETE CASCADE
)";

$sql_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    rol VARCHAR(30) NOT NULL DEFAULT 'Docente',
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
)";

mysql_query($sql_estudiantes, $conexion) or die(mysql_error($conexion));
mysql_query($sql_calificaciones, $conexion) or die(mysql_error($conexion));
mysql_query($sql_usuarios, $conexion) or die(mysql_error($conexion));

$verificar_paralelo = mysql_query("SHOW COLUMNS FROM estudiantes LIKE 'paralelo'", $conexion);
if ($verificar_paralelo && mysql_num_rows($verificar_paralelo) == 0) {
    mysql_query("ALTER TABLE estudiantes ADD COLUMN paralelo VARCHAR(10) NULL", $conexion) or die(mysql_error($conexion));
}

mysql_close($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instalación del Sistema Educativo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f3f7ff; color: #233; padding: 30px; }
        .box { max-width: 700px; margin: 40px auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        h1 { color: #1e4d8c; }
        .ok { color: #218838; font-weight: bold; }
        a { display: inline-block; margin-top: 15px; padding: 10px 16px; background: #1e4d8c; color: white; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Instalación completada</h1>
        <p class="ok">La base de datos y las tablas del sistema educativo han sido creadas correctamente.</p>   
        <a href="principal.php">Ir a la portada</a>        
</body>
</html>
