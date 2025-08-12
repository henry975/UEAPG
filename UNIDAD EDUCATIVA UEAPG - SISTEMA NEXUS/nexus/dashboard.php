<?php
// /nexus/dashboard.php (CÓDIGO CONFIRMADO)
require_once('includes/header.php');

// Proteger la página
if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit();
}

// Determinar qué página cargar. Por defecto, 'inicio'.
$pagina = isset($_GET['page']) ? $_GET['page'] : 'inicio';

// Array de páginas permitidas para la seguridad
$paginas_permitidas = array(
    'inicio', 
    'calendario', 
    'gestionar', 
    'administrar', 
    'exportar', 
    'crear_actividad'
);

// Incluir la vista correspondiente desde la carpeta /views/
if (in_array($pagina, $paginas_permitidas)) {
    $ruta_vista = 'views/' . $pagina . '.php';
    if (file_exists($ruta_vista)) {
        include($ruta_vista);
    } else {
        // Este es el error que veías. Ocurre si el archivo no existe en la carpeta /views.
        echo "<div class='panel-dashboard'><h3>Error: La vista solicitada no existe.</h3><p>Verifique que el archivo '{$ruta_vista}' exista.</p></div>";
    }
} else {
    // Si la página no es válida, mostrar el inicio por seguridad.
    include('views/inicio.php');
}

require_once('includes/footer.php');
?>