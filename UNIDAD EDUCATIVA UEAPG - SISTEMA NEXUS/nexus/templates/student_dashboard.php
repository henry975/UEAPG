<?php // /nexus/templates/student_dashboard.php ?>

<div class="panel-dashboard">
    <div class="menu-contextual">
        <a href="#calendario" class="boton-menu">Calendario de Actividades</a>
    </div>

    <div class="contenido-dashboard">
        <section id="inicio">
            <?php include('templates/homepage_content.php'); ?>
        </section>

        <section id="calendario" style="margin-top: 40px;">
             <h2 style="font-family: var(--fuente-titulos);">Calendario</h2>
             <?php include('templates/calendar_view.php'); ?>
        </section>
    </div>
</div>