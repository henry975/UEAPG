<?php
// /nexus/enroll.php (VERSIÓN SIMPLIFICADA CON 'REQUIRED')
require_once('includes/header.php');

// Seguridad
if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] !== 'estudiante') { header('Location: dashboard.php'); exit(); }
if (!isset($_GET['activity_id'])) { header('Location: dashboard.php'); exit(); }

$activity_id = intval($_GET['activity_id']);
$estudiante_id = $_SESSION['usuario_id'];
$success_message = '';
$error = '';
$script_email = '';

// Procesar el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // La validación 'required' del checkbox la hace el navegador antes de enviar.
    // Solo necesitamos una comprobación de seguridad en el servidor.
    if (isset($_POST['compromiso'])) {
        $nombre_completo_form = trim($_POST['nombre_completo']);
        $email_form = trim($_POST['correo_electronico']);
        
        $sql_insert = "INSERT INTO inscripciones (estudiante_id, actividad_id, fecha_inscripcion) VALUES ($estudiante_id, $activity_id, NOW())";
        if (mysqli_query($conn, $sql_insert)) {
            $success_message = '¡Inscripción Exitosa! Revisa tu correo electrónico para los horarios y más detalles.';
            
            // Lógica para preparar el correo con la tabla de horarios (sin cambios)
            $sql_activity = "SELECT titulo FROM actividades WHERE id = $activity_id";
            $actividad_data = mysqli_fetch_assoc(mysqli_query($conn, $sql_activity));
            $sql_horarios = "SELECT dias_sesion, hora_sesion FROM horarios_actividad WHERE actividad_id = $activity_id";
            $res_horarios = mysqli_query($conn, $sql_horarios);
            $horarios_html = "<p>A continuación se detallan los horarios programados:</p><table border='1' cellpadding='10' cellspacing='0' style='border-collapse: collapse; width: 100%; font-family: sans-serif;'><thead><tr style='background-color: #f2f2f2;'><th>Día de Sesión</th><th>Hora de Sesión</th></tr></thead><tbody>";
            while ($fila = mysqli_fetch_assoc($res_horarios)) {
                $horarios_html .= "<tr><td>" . htmlspecialchars($fila['dias_sesion']) . "</td><td>" . htmlspecialchars($fila['hora_sesion']) . "</td></tr>";
            }
            $horarios_html .= "</tbody></table>";
            $mensaje_notif = "Te has inscrito en '" . htmlspecialchars($actividad_data['titulo']) . "'. Revisa tu correo para los horarios.";
            $sql_notif = sprintf("INSERT INTO notificaciones (usuario_id, mensaje, fecha_creacion) VALUES (%d, '%s', NOW())", $estudiante_id, mysqli_real_escape_string($conn, $mensaje_notif));
            mysqli_query($conn, $sql_notif);
            $script_email = "<script>document.addEventListener('DOMContentLoaded', function() { enviarCorreoInscripcion({ nombre_estudiante: " . json_encode($nombre_completo_form) . ", email: " . json_encode($email_form) . ", actividad: " . json_encode($actividad_data['titulo']) . ", horarios: " . json_encode($horarios_html) . " }); });</script>";
        } else { $error = 'Error al procesar la inscripción. Es posible que ya estés inscrito.'; }
    } else {
        $error = "Debes aceptar el compromiso para poder inscribirte.";
    }
}

$sql_activity_form = "SELECT titulo FROM actividades WHERE id = $activity_id";
$actividad_data_form = mysqli_fetch_assoc(mysqli_query($conn, $sql_activity_form));
?>

<div class="panel-dashboard">
    <h2 class="titulo-vista">Inscripción a: <?php echo htmlspecialchars($actividad_data_form['titulo']); ?></h2>
    
    <?php if ($success_message): ?>
        <div class="mensaje-exito-general"><?php echo $success_message; ?></div>
        <div class="acciones-centradas">
            <a href="dashboard.php?page=calendario" class="boton">Volver al Calendario</a>
        </div>
        <?php echo $script_email; ?>
    <?php else: ?>
        <?php if ($error): ?> <div class="mensaje-aviso-general"><?php echo $error; ?></div> <?php endif; ?>
        
        <?php if ($error !== 'Ya te encuentras inscrito en esta actividad.'): ?>
        <p>Completa tus datos y acepta el compromiso para finalizar tu inscripción.</p>
        <form id="enroll-form" action="enroll.php?activity_id=<?php echo $activity_id; ?>" method="POST">
            
            <div class="campo-grupo">
                <label for="nombre_completo">Nombre completo</label>
                <input type="text" id="nombre_completo" name="nombre_completo" class="campo-input" required>
            </div>
            <div class="campo-grupo">
                <label for="correo_electronico">Correo electrónico</label>
                <input type="email" id="correo_electronico" name="correo_electronico" class="campo-input" required>
            </div>
            <div class="campo-grupo">
                <label for="numero_cedula">Número de cédula</label>
                <input type="text" id="numero_cedula" name="numero_cedula" class="campo-input" required>
            </div>
            
            <div class="campo-grupo-check">
                <input type="checkbox" id="compromiso" name="compromiso" required>
                <label for="compromiso">Me comprometo a cumplir esta actividad extracurricular.</label>
            </div>
            
            <div class="botones-accion">
                <a href="activity_details.php?id=<?php echo $activity_id; ?>" class="boton-secundario">Regresar</a>
                <button type="submit" id="enviar-inscripcion-btn" class="boton">Confirmar Inscripción</button>
            </div>
        </form>
        <?php else: // Si el único error es que ya está inscrito, mostramos el botón de regreso. ?>
            <div class="acciones-centradas">
                <a href="dashboard.php?page=calendario" class="boton">Volver al Calendario</a>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once('includes/footer.php'); ?>