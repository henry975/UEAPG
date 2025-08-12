<?php
// /nexus/activity_details.php
require_once('includes/header.php');

if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$actividad_id = intval($_GET['id']);
$sql = "SELECT * FROM actividades WHERE id = $actividad_id AND estado = 'aceptado'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "<p>Actividad no encontrada o no disponible.</p>";
    require_once('includes/footer.php');
    exit();
}

$actividad = mysqli_fetch_assoc($result);

// Determinar si el botón "Inscribirse" debe estar activo
$puede_inscribirse = (isset($_SESSION['rol']) && $_SESSION['rol'] === 'estudiante');
?>

<div class="panel-dashboard">
    <div class="detalle-actividad-contenedor">
        <div class="detalle-imagen-cabecera" style="background-image: url('uploads/<?php echo htmlspecialchars($actividad['imagen']); ?>');">
            <h1 class="detalle-titulo"><?php echo htmlspecialchars($actividad['titulo']); ?></h1>
            <span class="detalle-categoria"><?php echo htmlspecialchars($actividad['area']); ?></span>
        </div>
        
        <div class="detalle-cuerpo">
            <h3>Descripción Completa</h3>
            <p><?php echo nl2br(htmlspecialchars($actividad['descripcion'])); ?></p>
            
            <div class="grid-info">
                <div>
                    <h4>Período de la Actividad</h4>
                    <p><strong>Inicio:</strong> <?php echo date("d/m/Y", strtotime($actividad['fecha_inicio'])); ?></p>
                    <p><strong>Fin:</strong> <?php echo date("d/m/Y", strtotime($actividad['fecha_fin'])); ?></p>
                </div>
                <div>
                    <h4>Contacto para Consultas</h4>
                    <p><strong>Docente:</strong> <?php echo htmlspecialchars($actividad['nombre_docente']); ?></p>
                    <p><strong>Teléfono/Email:</strong> <?php echo htmlspecialchars($actividad['contacto']); ?></p>
                </div>
            </div>
            
            <div class="linea-separadora"></div>
            
            <div class="botones-accion">
                <a href="dashboard.php#calendario" class="boton-secundario">Regresar al Calendario</a>
                <?php if ($puede_inscribirse): ?>
                    <a href="enroll.php?activity_id=<?php echo $actividad['id']; ?>" class="boton">Inscribirse</a>
                <?php else: ?>
                    <button class="boton" disabled title="Solo los estudiantes pueden inscribirse.">Inscribirse</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once('includes/footer.php'); ?>