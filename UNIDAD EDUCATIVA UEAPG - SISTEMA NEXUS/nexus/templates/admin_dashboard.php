<?php // /nexus/templates/admin_dashboard.php ?>

<div class="panel-dashboard">
    <div class="menu-contextual">
        <a href="#gestionar" class="boton-menu">Gestionar Actividades</a>
        <a href="#calendario" class="boton-menu">Calendario</a>
        <a href="#exportar" class="boton-menu">Exportar Datos</a>
    </div>

    <div class="contenido-dashboard">
        <section id="inicio">
            <?php include('homepage_content.php'); ?>
        </section>

        <section id="gestionar" style="margin-top: 40px;">
            <h2 style="font-family: var(--fuente-titulos);">Gestionar Actividades</h2>
            <p>Aquí puedes aprobar o rechazar las nuevas actividades propuestas por los organizadores.</p>
            <div class="lista-gestion">
                <?php
                // Consultar todas las actividades, mostrando las pendientes primero
                $sql_act = "SELECT a.id, a.titulo, a.estado, u.nombres_completos 
                            FROM actividades a 
                            JOIN usuarios u ON a.organizador_id = u.id 
                            ORDER BY FIELD(a.estado, 'pendiente', 'aceptado', 'rechazado'), a.fecha_creacion DESC";
                $res_act = mysqli_query($conn, $sql_act);

                if (mysqli_num_rows($res_act) == 0) {
                    echo "<p>No hay actividades para gestionar en este momento.</p>";
                } else {
                    while ($actividad = mysqli_fetch_assoc($res_act)) {
                        echo "<div class='item-gestion " . htmlspecialchars($actividad['estado']) . "'>";
                        echo "<span><strong>Actividad:</strong> \"" . htmlspecialchars($actividad['titulo']) . "\"<br><small>Propuesto por: " . htmlspecialchars($actividad['nombres_completos']) . "</small></span>";
                        
                        if ($actividad['estado'] === 'pendiente') {
                            echo "<div class='acciones'>";
                            // Formulario para Aprobar
                            echo "<form action='admin_actions.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='activity_id' value='" . $actividad['id'] . "'>
                                    <input type='hidden' name='action' value='aprobar'>
                                    <button type='submit' class='boton-aprobar'>Aprobar</button>
                                  </form>";
                            // Formulario para Rechazar
                            echo "<form action='admin_actions.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='activity_id' value='" . $actividad['id'] . "'>
                                    <input type='hidden' name='action' value='rechazar'>
                                    <button type='submit' class='boton-rechazar'>Rechazar</button>
                                  </form>";
                            echo "</div>";
                        }
                        echo "</div>";
                    }
                }
                ?>
            </div>
        </section>

        <section id="calendario" style="margin-top: 40px;">
             <h2 style="font-family: var(--fuente-titulos);">Calendario de Actividades</h2>
             <?php include('calendar_view.php'); ?>
        </section>

        <section id="exportar" style="margin-top: 40px;">
            <h2 style="font-family: var(--fuente-titulos);">Exportar Datos</h2>
            <p>Genera reportes en formato CSV, compatibles con Excel.</p>
            
            <div class="exportar-seccion">
                <h4>Reportes Individuales por Actividad</h4>
                <?php
                $sql_act_export = "SELECT id, titulo FROM actividades WHERE estado = 'aceptado'";
                $res_act_export = mysqli_query($conn, $sql_act_export);
                while ($act_export = mysqli_fetch_assoc($res_act_export)) {
                    echo "<div class='item-gestion'>
                            <span>" . htmlspecialchars($act_export['titulo']) . "</span>
                            <a href='export.php?type=activity&id=" . $act_export['id'] . "' class='boton-menu'>Generar Reporte</a>
                          </div>";
                }
                ?>
            </div>

            <div class="exportar-seccion" style="margin-top: 30px;">
                <h4>Reporte Completo de Usuarios</h4>
                <div class='item-gestion'>
                    <span>Exportar un listado de todos los usuarios registrados en el sistema.</span>
                    <a href='export.php?type=all_users' class='boton-menu'>Generar Reporte</a>
                </div>
            </div>
        </section>
    </div>
</div>