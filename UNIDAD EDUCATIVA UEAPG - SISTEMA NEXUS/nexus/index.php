<?php
// /nexus/index.php
include('includes/header.php');

// Si el usuario ya inició sesión, redirigirlo al dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}
?>

<div class="contenedor-formulario contenedor-rol">
    <h1 class="titulo-formulario"> Unidad Educativa</br>Alfredo Pérez Guerrero</h1>
    <h2 class="subtitulo-formulario">Nexus Plataforma de<br>Actividades Extracurriculares</h2>

    <a href="login.php?rol=organizador" class="boton boton-grande">Organizador</a>
    <a href="login.php?rol=estudiante" class="boton boton-grande">Estudiante</a>
</div>

<?php include('includes/footer.php'); ?>