<?php
// /portal_uepag/index.php (VERSIÓN FINAL)

// Determina qué página cargar. Por defecto, 'inicio'.
$pagina = isset($_GET['page']) ? $_GET['page'] : 'inicio';

// Lista de páginas permitidas para seguridad
$paginas_permitidas = array(
    'inicio', 
    'historia', 
    'mision_vision', 
    'himno',
    'galeria',
    'contacto'
);

if (!in_array($pagina, $paginas_permitidas)) {
    $pagina = 'inicio';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UEAPG</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="img/icono1.ico">
</head>
<body>

    <div class="sitio-contenedor">
        <header class="encabezado">
            <div class="contenedor">
                <div class="logo">
                    <a href="index.php?page=inicio"><span>🎓</span> Nexus</a>
                </div>
                <nav class="navegacion-principal">
                    <ul>
                        <li><a href="index.php?page=inicio" class="<?php if($pagina === 'inicio') echo 'activo'; ?>"><span>&#127968;</span> Inicio</a></li>
                        <li><a href="index.php?page=historia" class="<?php if($pagina === 'historia') echo 'activo'; ?>"><span>&#128220;</span> Historia</a></li>
                        <li><a href="index.php?page=mision_vision" class="<?php if($pagina === 'mision_vision') echo 'activo'; ?>"><span>&#127919;</span> Misión y Visión</a></li>
                        <li><a href="index.php?page=himno" class="<?php if($pagina === 'himno') echo 'activo'; ?>"><span>&#127925;</span> Himno</a></li>
                        <li><a href="index.php?page=galeria" class="<?php if($pagina === 'galeria') echo 'activo'; ?>"><span>&#128444;</span> Galería</a></li>
                        <li><a href="index.php?page=contacto" class="<?php if($pagina === 'contacto') echo 'activo'; ?>"><span>&#9993;</span> Contacto</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <main class="contenido-principal">
            <?php
            // Cargar el contenido de la vista correspondiente
            include 'views/' . $pagina . '.php';
            ?>
        </main>

        <footer class="pie-de-pagina">
            <div class="contenedor">
                <p>&copy; <?php echo date("Y"); ?> Unidad Educativa Alfredo Pérez Guerrero. Todos los derechos reservados.</p>
            </div>
        </footer>
    </div>

    <div class="modal-superposicion" id="galleryModal">
        <span class="modal-cerrar" id="closeModal">&times;</span>
        <div class="modal-contenido">
            <img src="" alt="Imagen ampliada" id="modalImage">
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>