<?php // /nexus/views/calendario.php (VERSIÓN FINAL DE PRODUCCIÓN) ?>

<div class="panel-dashboard">
    <?php
    function generarCalendarioConTarjetas($mes, $anio, $conn) {
        // Asegura que el mes tenga dos dígitos (ej. '06')
        $mes_formateado = str_pad($mes, 2, '0', STR_PAD_LEFT);
        
        $primer_dia_mes = "{$anio}-{$mes_formateado}-01";
        $ultimo_dia_mes = date("Y-m-t", strtotime($primer_dia_mes));
        
        $sql = "SELECT id, titulo, imagen, fecha_inicio, fecha_fin FROM actividades 
                WHERE estado = 'aceptado' 
                AND fecha_inicio <= '$ultimo_dia_mes' 
                AND fecha_fin >= '$primer_dia_mes'";
        
        $resultado = mysqli_query($conn, $sql);
        $actividades = array();
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $actividades[] = $fila;
        }

        $dias_semana = array('Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo');
        $primer_dia_timestamp = strtotime($primer_dia_mes);
        $dias_en_mes = date('t', $primer_dia_timestamp);
        $dia_semana_primer_dia = date('N', $primer_dia_timestamp);
        $meses_es = array('June'=>'Junio', 'July'=>'Julio', 'August'=>'Agosto');
        $nombre_mes_es = $meses_es[date('F', $primer_dia_timestamp)];

        $html = "<div class='contenedor-calendario-grande'>";
        $mes_anterior_nombre = isset($meses_es[date('F', strtotime("-1 month", $primer_dia_timestamp))]) ? $meses_es[date('F', strtotime("-1 month", $primer_dia_timestamp))] : '';
        $mes_siguiente_nombre = isset($meses_es[date('F', strtotime("+1 month", $primer_dia_timestamp))]) ? $meses_es[date('F', strtotime("+1 month", $primer_dia_timestamp))] : '';
        
        $html .= "<div class='navegacion-calendario'>";
        if ($mes > 6) { $html .= "<a href='dashboard.php?page=calendario&mes=".($mes-1)."'>&lt;&lt; ". $mes_anterior_nombre ."</a>"; } else { $html .= "<div></div>"; }
        $html .= "<h3>" . $nombre_mes_es . " " . $anio . "</h3>";
        if ($mes < 8) { $html .= "<a href='dashboard.php?page=calendario&mes=".($mes+1)."'>". $mes_siguiente_nombre ." &gt;&gt;</a>"; } else { $html .= "<div></div>"; }
        $html .= "</div>";
        
        $html .= "<table class='tabla-calendario-grande'>";
        $html .= "<thead><tr>";
        foreach ($dias_semana as $dia) { $html .= "<th>{$dia}</th>"; }
        $html .= "</tr></thead><tbody><tr>";

        for ($i = 1; $i < $dia_semana_primer_dia; $i++) { $html .= "<td></td>"; }

        for ($dia_actual = 1; $dia_actual <= $dias_en_mes; $dia_actual++) {
            $fecha_completa = "{$anio}-{$mes_formateado}-" . str_pad($dia_actual, 2, '0', STR_PAD_LEFT);
            if (date('N', strtotime($fecha_completa)) == 1 && $dia_actual > 1) { $html .= "</tr><tr>"; }
            
            $html .= "<td><div class='numero-dia'>{$dia_actual}</div><div class='contenido-dia'>";
            
            foreach ($actividades as $act) {
                if ($act['fecha_inicio'] == $fecha_completa) {
                    $html .= "<a href='activity_details.php?id={$act['id']}' class='tarjeta-calendario inicio' title='" . htmlspecialchars($act['titulo']) . "'>";
                    $html .= "<img src='uploads/" . htmlspecialchars($act['imagen']) . "' alt='Imagen de la actividad'>";
                    $html .= "<div class='titulo-cal'>" . htmlspecialchars($act['titulo']) . "</div>";
                    $html .= "<div class='etiqueta-cal'>Inicio</div>";
                    $html .= "</a>";
                }
                if ($act['fecha_fin'] == $fecha_completa) {
                     $html .= "<a href='activity_details.php?id={$act['id']}' class='tarjeta-calendario fin' title='" . htmlspecialchars($act['titulo']) . "'>";
                    $html .= "<img src='uploads/" . htmlspecialchars($act['imagen']) . "' alt='Imagen de la actividad'>";
                    $html .= "<div class='titulo-cal'>" . htmlspecialchars($act['titulo']) . "</div>";
                    $html .= "<div class='etiqueta-cal'>Fin</div>";
                    $html .= "</a>";
                }
            }
            $html .= "</div></td>";
        }
        
        $dia_semana_ultimo_dia = date('N', strtotime($ultimo_dia_mes));
        for ($i = $dia_semana_ultimo_dia; $i < 7; $i++) { $html .= "<td></td>"; }

        $html .= "</tr></tbody></table></div>";
        return $html;
    }

    $mes_actual = isset($_GET['mes']) ? intval($_GET['mes']) : 6;
    if ($mes_actual < 6 || $mes_actual > 8) { $mes_actual = 6; }
    echo generarCalendarioConTarjetas($mes_actual, 2025, $conn);
    ?>
</div>