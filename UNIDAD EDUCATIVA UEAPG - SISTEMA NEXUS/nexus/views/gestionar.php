<?php // /nexus/views/gestionar.php (VERSIÓN MEJORADA) ?>
<div class="panel-dashboard">
    <h2 class="titulo-vista">Gestionar Actividades Propuestas</h2>
    <p>Revisa y modera las nuevas actividades enviadas por los organizadores.</p>

    <?php
    $sql = "SELECT a.id, a.titulo, a.estado, u.nombres_completos 
            FROM actividades a JOIN usuarios u ON a.organizador_id = u.id 
            ORDER BY FIELD(a.estado, 'pendiente') DESC, a.fecha_creacion DESC";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        while ($actividad = mysqli_fetch_assoc($res)) {
            echo "<div class='item-card " . htmlspecialchars($actividad['estado']) . "'>";
            echo "<div class='info'>
                    <h4>" . htmlspecialchars($actividad['titulo']) . "</h4>
                    <small>Propuesto por: " . htmlspecialchars($actividad['nombres_completos']) . "</small>
                  </div>";
            
            if ($actividad['estado'] === 'pendiente') {
                echo "<div class='acciones'>
                        <form action='admin_actions.php' method='POST' style='display:inline;'>
                            <input type='hidden' name='activity_id' value='" . $actividad['id'] . "'>
                            <input type='hidden' name='action' value='aprobar'>
                            <button type='submit' class='boton-accion aprobar'>Aprobar</button>
                        </form>
                        <form action='admin_actions.php' method='POST' style='display:inline;'>
                            <input type='hidden' name='activity_id' value='" . $actividad['id'] . "'>
                            <input type='hidden' name='action' value='rechazar'>
                            <button type='submit' class='boton-accion rechazar'>Rechazar</button>
                        </form>
                      </div>";
            }
            echo "</div>";
        }
    } else { echo "<p>No hay actividades para gestionar.</p>"; }
    ?>
</div>