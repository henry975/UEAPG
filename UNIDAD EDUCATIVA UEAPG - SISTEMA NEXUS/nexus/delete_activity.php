<?php
// /nexus/delete_activity.php
require_once('config.php');

// Proteger: solo administradores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activity_id'])) {
    $activity_id = intval($_POST['activity_id']);

    // 1. Obtener el nombre de la imagen para borrar el archivo
    $sql_img = "SELECT imagen FROM actividades WHERE id = $activity_id";
    $res_img = mysqli_query($conn, $sql_img);
    if ($fila_img = mysqli_fetch_assoc($res_img)) {
        $ruta_imagen = 'uploads/' . $fila_img['imagen'];
        if (file_exists($ruta_imagen)) {
            unlink($ruta_imagen); // Borrar el archivo de imagen del servidor
        }
    }

    // 2. Borrar en orden para respetar las claves foráneas
    mysqli_query($conn, "DELETE FROM inscripciones WHERE actividad_id = $activity_id");
    mysqli_query($conn, "DELETE FROM horarios_actividad WHERE actividad_id = $activity_id");
    mysqli_query($conn, "DELETE FROM actividades WHERE id = $activity_id");

    // Redirigir de vuelta a la página de administración
    header('Location: dashboard.php?page=administrar&status=deleted');
    exit();
}
?>