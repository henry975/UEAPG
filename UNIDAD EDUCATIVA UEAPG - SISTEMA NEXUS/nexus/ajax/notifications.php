<?php
// /nexus/ajax/notifications.php
require_once('../config.php');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(array('error' => 'No autorizado'));
    exit();
}

header('Content-Type: application/json');
$usuario_id = intval($_SESSION['usuario_id']);
$mode = isset($_GET['mode']) ? $_GET['mode'] : '';
$response = array();

switch ($mode) {
    case 'fetch':
        $sql_count = "SELECT COUNT(id) as unread_count FROM notificaciones WHERE usuario_id = $usuario_id AND leida = 0";
        $data_count = mysqli_fetch_assoc(mysqli_query($conn, $sql_count));
        $response['unread_count'] = $data_count['unread_count'];

        $sql_list = "SELECT mensaje, fecha_creacion FROM notificaciones WHERE usuario_id = $usuario_id ORDER BY fecha_creacion DESC LIMIT 5";
        $res_list = mysqli_query($conn, $sql_list);
        $notificaciones = array();
        while ($row = mysqli_fetch_assoc($res_list)) {
            $notificaciones[] = $row;
        }
        $response['list'] = $notificaciones;
        break;

    case 'mark_read':
        $sql = "UPDATE notificaciones SET leida = 1 WHERE usuario_id = $usuario_id AND leida = 0";
        mysqli_query($conn, $sql);
        $response['success'] = true;
        break;

    default:
        $response['error'] = 'Modo no válido.';
        break;
}

echo json_encode($response);
?>