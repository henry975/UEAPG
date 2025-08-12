<?php
// /nexus/export.php
require_once('config.php');

// Proteger: solo administradores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die('Acceso no autorizado.');
}

$type = isset($_GET['type']) ? $_GET['type'] : '';

if ($type === 'all_users') {
    // --- Exportar todos los usuarios ---
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=nexus_reporte_todos_los_usuarios.csv');

    $output = fopen('php://output', 'w');
    // Escribir la cabecera del CSV
    fputcsv($output, array('ID', 'Nombre Completo', 'Email', 'Cedula', 'Nombre de Usuario', 'Rol Asignado', 'Fecha de Registro'));

    $sql = "SELECT id, nombres_completos, email, cedula, nombre_usuario, rol, fecha_registro FROM usuarios ORDER BY id ASC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }
    fclose($output);

} elseif ($type === 'activity' && isset($_GET['id'])) {
    // --- Exportar inscritos por actividad ---
    $activity_id = intval($_GET['id']);
    
    // Obtener título de la actividad para el nombre del archivo
    $sql_act = "SELECT titulo FROM actividades WHERE id = $activity_id";
    $res_act = mysqli_query($conn, $sql_act);
    $act_info = mysqli_fetch_assoc($res_act);
    $filename = 'nexus_inscritos_' . preg_replace('/[^a-z0-9_]/i', '_', $act_info['titulo']) . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=' . $filename);

    $output = fopen('php://output', 'w');
    fputcsv($output, array('ID Inscrito', 'Nombre Completo', 'Email', 'Cedula', 'Fecha de Inscripcion'));

    // Consulta para obtener los datos de los inscritos
    $sql = "SELECT u.id, u.nombres_completos, u.email, u.cedula, i.fecha_inscripcion 
            FROM inscripciones i
            JOIN usuarios u ON i.estudiante_id = u.id
            WHERE i.actividad_id = $activity_id
            ORDER BY u.nombres_completos ASC";
            
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        fputcsv($output, $row);
    }
    fclose($output);
    
} else {
    die('Tipo de reporte no válido.');
}

exit();
?>