<?php
// /nexus/includes/header.php (VERSIÓN ESTRUCTURA CORREGIDA)
@require_once('config.php');
$usuario_logueado = isset($_SESSION['usuario_id']);
$rol_usuario = isset($_SESSION['rol']) ? $_SESSION['rol'] : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nexus</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="img/icono2.ico">
    <?php if ($usuario_logueado): ?>
        <link rel="stylesheet" href="css/dashboard.css">
    <?php endif; ?>
</head>
<body>

<?php if ($usuario_logueado): ?>
    <header class="encabezado-fijo">
        <div class="encabezado-contenido">
            <a href="dashboard.php?page=inicio" class="logo-nexus">NEXUS</a>
            <nav class="navegacion-usuario">
                <span class="bienvenida-usuario">
                    Bienvenido, <?php echo htmlspecialchars($_SESSION['nombres_completos']); ?>
                </span>
                <div class="icono-notificacion" id="notif-icon">
                    &#128276;
                    <span class="contador-notificaciones" id="notif-count">0</span>
                    <div class="panel-notificaciones" id="notif-panel"></div>
                </div>
                <a href="logout.php" class="boton-cerrar-sesion">Cerrar Sesión</a>
            </nav>
        </div>
    </header>
    
    <?php // /nexus/includes/header.php (AÑADIR EL NUEVO BOTÓN) ?>
        <aside class="menu-lateral">
            <h3>Menú</h3>
            <?php if ($rol_usuario === 'admin'): ?>
                <a href="dashboard.php?page=gestionar" class="boton-menu">Gestionar</a>
                <a href="dashboard.php?page=administrar" class="boton-menu">Administrar</a>
                <a href="dashboard.php?page=calendario" class="boton-menu">Calendario</a>
                <a href="dashboard.php?page=exportar" class="boton-menu">Exportar Datos</a>
            <?php endif; ?>
            
            <?php if ($rol_usuario === 'organizador'): ?>
                <a href="dashboard.php?page=crear_actividad" class="boton-menu">Crear Actividad</a>
                <a href="dashboard.php?page=calendario" class="boton-menu">Calendario</a>
            <?php endif; ?>

            <?php if ($rol_usuario === 'estudiante'): ?>
                <a href="dashboard.php?page=calendario" class="boton-menu">Calendario</a>
            <?php endif; ?>

            <div class="menu-seccion-peligro">
                <a href="delete_account.php" 
                   class="boton-menu boton-peligro" 
                   onclick="return confirm('¿Estás seguro de que quieres borrar tu cuenta? Esta acción es irreversible y eliminará todos tus datos.');">
                   Borrar Cuenta
                </a>
            </div>
            </aside>
        <main class="contenido-dashboard">
<?php endif; ?>