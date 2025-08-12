<?php
// Iniciar la sesión en todos los archivos que lo requieran
session_start();

// --- 1. Parámetros de Conexión ---
$db_host = 'localhost';
$db_user = 'root';
$db_pass = ''; // Por defecto en EasyPHP es vacío
$db_name = 'nexus_db';

// --- 2. Conexión para crear la BD ---
$conn_init = mysqli_connect($db_host, $db_user, $db_pass);
if (!$conn_init) {
    die('Error de Conexión al Servidor: ' . mysqli_connect_error());
}

// --- 3. Creación de la Base de Datos (si no existe) ---
$sql_db = "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8 COLLATE utf8_general_ci";
if (!mysqli_query($conn_init, $sql_db)) {
    die('Error al crear la base de datos: ' . mysqli_error($conn_init));
}
mysqli_close($conn_init);

// --- 4. Conexión a la BD específica ---
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Error de Conexión a la BD ' . $db_name . ': ' . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8");

// --- 5. Creación de Tablas (si no existen) ---

// Tabla de Usuarios
$sql_usuarios = "
CREATE TABLE IF NOT EXISTS usuarios (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nombres_completos VARCHAR(100) NOT NULL,
    apellidos_completos VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    cedula VARCHAR(20) NOT NULL UNIQUE,
    fecha_nacimiento DATE NOT NULL,
    nombre_usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT NULL,
    pregunta_seguridad VARCHAR(255) NOT NULL,
    respuesta_seguridad VARCHAR(255) NOT NULL,
    estado ENUM('temporal', 'activo', 'bloqueado') DEFAULT 'temporal',
    intentos_fallidos INT(1) DEFAULT 0,
    bloqueado_hasta DATETIME DEFAULT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $sql_usuarios)) { die('Error al crear la tabla usuarios: ' . mysqli_error($conn)); }

// Tabla de Actividades
$sql_actividades = "
CREATE TABLE IF NOT EXISTS actividades (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    organizador_id INT(11) NOT NULL,
    nombre_docente VARCHAR(255) NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    area VARCHAR(100) NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    contacto VARCHAR(50) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    estado ENUM('pendiente', 'aceptado', 'rechazado') DEFAULT 'pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizador_id) REFERENCES usuarios(id)
)";
if (!mysqli_query($conn, $sql_actividades)) { die('Error al crear la tabla actividades: ' . mysqli_error($conn)); }

// Tabla de Horarios
$sql_horarios = "
CREATE TABLE IF NOT EXISTS horarios_actividad (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    actividad_id INT(11) NOT NULL,
    dias_sesion VARCHAR(100) NOT NULL,
    hora_sesion VARCHAR(100) NOT NULL,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE CASCADE
)";
if (!mysqli_query($conn, $sql_horarios)) { die('Error al crear la tabla horarios_actividad: ' . mysqli_error($conn)); }

// Tabla de Inscripciones
$sql_inscripciones = "
CREATE TABLE IF NOT EXISTS inscripciones (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    estudiante_id INT(11) NOT NULL,
    actividad_id INT(11) NOT NULL,
    fecha_inscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY (estudiante_id, actividad_id),
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id),
    FOREIGN KEY (actividad_id) REFERENCES actividades(id)
)";
if (!mysqli_query($conn, $sql_inscripciones)) { die('Error al crear la tabla inscripciones: ' . mysqli_error($conn)); }

// Tabla de Notificaciones
$sql_notificaciones = "
CREATE TABLE IF NOT EXISTS notificaciones (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT(11) NOT NULL,
    mensaje TEXT NOT NULL,
    leida TINYINT(1) DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
)";
if (!mysqli_query($conn, $sql_notificaciones)) { die('Error al crear la tabla notificaciones: ' . mysqli_error($conn)); }

// El objeto $conn está ahora disponible para otros archivos.
// Incluir el archivo de funciones
require_once('includes/functions.php');
?>