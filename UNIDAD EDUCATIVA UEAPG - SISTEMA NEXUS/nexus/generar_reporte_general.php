<?php
// /nexus/generar_reporte_general.php
require_once('config.php');

// Seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { die('Acceso no autorizado.'); }

// Cabeceras para forzar descarga de Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=nexus_reporte_general_usuarios.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Consulta de datos
$sql = "SELECT id, nombres_completos, email, cedula, nombre_usuario, rol, fecha_registro FROM usuarios ORDER BY id ASC";
$resultado = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"></head>
<body>
    <h1>Reporte General de Usuarios - Nexus</h1>
    <p>Generado el: <?php echo date("d-m-Y H:i:s"); ?></p>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Cédula</th>
                <th>Usuario</th>
                <th>Rol Inicial</th>
                <th>Fecha Registro</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($fila['id']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombres_completos']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['email']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['cedula']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['nombre_usuario']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['rol']) . "</td>";
                echo "<td>" . htmlspecialchars($fila['fecha_registro']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>