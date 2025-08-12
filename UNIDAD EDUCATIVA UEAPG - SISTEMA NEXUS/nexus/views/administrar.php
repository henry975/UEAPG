<?php // /nexus/views/administrar.php (VERSIÓN MEJORADA) ?>
<div class="panel-dashboard">
    <h2 class="titulo-vista">Administrar Actividades Aprobadas</h2>
    <p>Elimina permanentemente actividades existentes. Esta acción es irreversible.</p>

    <?php
    $sql = "SELECT id, titulo FROM actividades WHERE estado = 'aceptado' ORDER BY titulo ASC";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        while ($actividad = mysqli_fetch_assoc($res)) {
            echo "<div class='item-card aceptado'>";
            echo "<div class='info'><h4>" . htmlspecialchars($actividad['titulo']) . "</h4></div>";
            echo "<div class='acciones'>
                    <form action='delete_activity.php' method='POST' onsubmit='return confirm(\"¿Estás seguro de que quieres eliminar esta actividad? Se borrarán todas sus inscripciones.\");' style='display:inline;'>
                        <input type='hidden' name='activity_id' value='" . $actividad['id'] . "'>
                        <button type='submit' class='boton-accion eliminar'>Eliminar</button>
                    </form>
                  </div>";
            echo "</div>";
        }
    } else { echo "<p>No hay actividades aprobadas para administrar.</p>"; }
    ?>
</div>