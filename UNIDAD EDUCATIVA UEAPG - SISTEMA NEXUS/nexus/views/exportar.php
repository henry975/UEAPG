<?php // /nexus/views/exportar.php (VERSIÓN MEJORADA) ?>
<div class="panel-dashboard">
    <h2 class="titulo-vista">Exportar Datos a Excel</h2>
    <p>Genera reportes de usuarios y de inscritos por actividad en formato `.xls`.</p>

    <div class="item-card">
        <div class="info">
            <h4>Reporte General de Usuarios</h4>
            <small>Exporta un listado de todos los usuarios registrados en el sistema.</small>
        </div>
        <div class="acciones">
            <a href='generar_reporte_general.php' class='boton-menu'>Generar Reporte</a>
        </div>
    </div>

    <h3 style="margin-top: 40px; font-family: var(--fuente-titulos);">Reportes por Actividad</h3>
    <?php
    $sql_act_export = "SELECT id, titulo FROM actividades WHERE estado = 'aceptado' ORDER BY titulo ASC";
    $res_act_export = mysqli_query($conn, $sql_act_export);
    if (mysqli_num_rows($res_act_export) > 0) {
        while ($act_export = mysqli_fetch_assoc($res_act_export)) {
            echo "<div class='item-card'>
                    <div class='info'>
                        <h4>Inscritos en: \"" . htmlspecialchars($act_export['titulo']) . "\"</h4>
                    </div>
                    <div class='acciones'>
                        <a href='generar_reporte_individual.php?id=" . $act_export['id'] . "' class='boton-menu'>Generar Reporte</a>
                    </div>
                  </div>";
        }
    } else { echo "<p>No hay actividades aprobadas para generar reportes individuales.</p>"; }
    ?>
</div>