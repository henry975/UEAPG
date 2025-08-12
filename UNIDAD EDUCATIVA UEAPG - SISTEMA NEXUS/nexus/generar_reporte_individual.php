<?php
// /nexus/generar_reporte_individual.php
require_once('config.php');

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { die('Acceso no autorizado.'); }
if (!isset($_GET['id'])) { die('No se especificó una actividad.'); }

$activity_id = intval($_GET['id']);

// Obtener título de la actividad
$sql_act = "SELECT titulo FROM actividades WHERE id = $activity_id";
$res_act = mysqli_query($conn, $sql_act);
$act_info = mysqli_fetch_assoc($res_act);
$filename = "nexus_inscritos_" . preg_replace('/[^a-z0-9_]/i', '_', $act_info['titulo']) . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=" . $filename);
header("Pragma: no-cache");
header("Expires: 0");

// Consulta de datos de inscritos
$sql = "SELECT u.id, u.nombres_completos, u.email, u.cedula, i.fecha_inscripcion 
        FROM inscripciones i
        JOIN usuarios u ON i.estudiante_id = u.id
        WHERE i.actividad_id = $activity_id
        ORDER BY u.nombres_completos ASC";
$resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"></head>
<body>
    <h1>Reporte de Inscritos - <?php echo htmlspecialchars($act_info['titulo']); ?></h1>
    <p>Generado el: <?php echo date("d-m-Y H:i:s"); ?></p>
    <table border="1">
        <thead>
            <tr>
                <th>ID Estudiante</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Cédula</th>
                <th>Fecha de Inscripción</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(mysqli_num_rows($resultado) > 0){
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['nombres_completos']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['cedula']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['fecha_inscripcion']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay inscritos en esta actividad.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>