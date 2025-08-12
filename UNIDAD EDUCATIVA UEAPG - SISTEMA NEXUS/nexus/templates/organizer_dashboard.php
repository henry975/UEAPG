<?php // /nexus/templates/organizer_dashboard.php ?>

<div class="panel-dashboard">
    <div class="menu-contextual">
        <a href="crear_actividad.php" class="boton-menu">Crear Nueva Actividad</a>
        <a href="#calendario" class="boton-menu">Calendario</a>
    </div>

    <div class="contenido-dashboard">
        <section id="inicio">
            <?php include('homepage_content.php'); ?>
        </section>

        <section id="calendario" style="margin-top: 40px;">
             <h2 style="font-family: var(--fuente-titulos);">Calendario de Actividades</h2>
             <?php include('calendar_view.php'); ?>
        </section>
    </div>
</div>