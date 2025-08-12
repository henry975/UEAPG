<?php
// /nexus/admin_actions.php
require_once('config.php');

// Proteger: solo administradores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['activity_id']) && isset($_POST['action'])) {
    $activity_id = intval($_POST['activity_id']);
    $action = $_POST['action'];
    $nuevo_estado = '';
    $mensaje_notif = '';

    if ($action === 'aprobar') {
        $nuevo_estado = 'aceptado';
        $mensaje_notif = 'ha sido APROBADA y ya está visible en el calendario.';
    } elseif ($action === 'rechazar') {
        $nuevo_estado = 'rechazado';
        $mensaje_notif = 'ha sido RECHAZADA. Revisa los detalles o contacta a soporte.';
    }

    if (!empty($nuevo_estado)) {
        // 1. Actualizar el estado de la actividad
        $sql_update = "UPDATE actividades SET estado = '$nuevo_estado' WHERE id = $activity_id";
        mysqli_query($conn, $sql_update);

        // 2. Obtener datos para la notificación
        $sql_info = "SELECT organizador_id, titulo FROM actividades WHERE id = $activity_id";
        $res_info = mysqli_query($conn, $sql_info);
        $info = mysqli_fetch_assoc($res_info);
        
        if ($info) {
            // 3. Crear la notificación para el organizador
            $mensaje = "Tu actividad '" . htmlspecialchars($info['titulo']) . "' " . $mensaje_notif;
            $sql_notif = sprintf("INSERT INTO notificaciones (usuario_id, mensaje, fecha_creacion) VALUES (%d, '%s', NOW())",
                intval($info['organizador_id']),
                mysqli_real_escape_string($conn, $mensaje)
            );
            mysqli_query($conn, $sql_notif);
        }
    }
}

// Redirigir de vuelta al dashboard del admin, a la sección de gestión
header('Location: dashboard.php#gestionar');
exit();
?>