<?php
// /nexus/delete_account.php
require_once('config.php');

// 1. Seguridad: Asegurarse de que un usuario haya iniciado sesión
if (!isset($_SESSION['usuario_id']) || !isset($_SESSION['rol'])) {
    header('Location: index.php'); // Si no hay sesión, redirigir
    exit();
}

$usuario_id = intval($_SESSION['usuario_id']);
$rol = $_SESSION['rol'];

// 2. Lógica de borrado según el rol
// Si el usuario es un ORGANIZADOR, primero debemos borrar sus actividades
if ($rol === 'organizador') {
    // a. Encontrar todas las actividades creadas por este organizador
    $sql_actividades = "SELECT id, imagen FROM actividades WHERE organizador_id = $usuario_id";
    $res_actividades = mysqli_query($conn, $sql_actividades);
    
    while ($actividad = mysqli_fetch_assoc($res_actividades)) {
        $actividad_id = $actividad['id'];
        
        // b. Borrar las inscripciones y horarios de cada actividad
        mysqli_query($conn, "DELETE FROM inscripciones WHERE actividad_id = $actividad_id");
        mysqli_query($conn, "DELETE FROM horarios_actividad WHERE actividad_id = $actividad_id");
        
        // c. Borrar el archivo de imagen de la actividad del servidor
        $ruta_imagen = 'uploads/' . $actividad['imagen'];
        if (file_exists($ruta_imagen)) {
            unlink($ruta_imagen);
        }
    }
    
    // d. Borrar todas las actividades del organizador
    mysqli_query($conn, "DELETE FROM actividades WHERE organizador_id = $usuario_id");
}

// Si el usuario es un ESTUDIANTE, borrar sus inscripciones
if ($rol === 'estudiante') {
    mysqli_query($conn, "DELETE FROM inscripciones WHERE estudiante_id = $usuario_id");
}

// 3. Borrar las notificaciones del usuario (para todos los roles)
mysqli_query($conn, "DELETE FROM notificaciones WHERE usuario_id = $usuario_id");

// 4. Finalmente, borrar al usuario de la tabla principal
mysqli_query($conn, "DELETE FROM usuarios WHERE id = $usuario_id");

// 5. Destruir la sesión (logout)
session_destroy();

// 6. Redirigir a la página de inicio
header('Location: index.php?status=account_deleted');
exit();
?>