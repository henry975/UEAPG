<?php
// /nexus/templates/calendar_view.php

function generarCalendarioHTML($mes, $anio, $conn) {
    // --- Obtener actividades aprobadas para el mes ---
    $actividades = array();
    $primer_dia_mes = "{$anio}-{$mes}-01";
    $ultimo_dia_mes = date("Y-m-t", strtotime($primer_dia_mes));
    
    $sql = "SELECT id, titulo, fecha_inicio, fecha_fin FROM actividades 
            WHERE estado = 'aceptado' AND 
                  ((fecha_inicio BETWEEN '$primer_dia_mes' AND '$ultimo_dia_mes') OR 
                   (fecha_fin BETWEEN '$primer_dia_mes' AND '$ultimo_dia_mes'))";
    
    $resultado = mysqli_query($conn, $sql);
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $actividades[] = $fila;
    }

    // --- Lógica del Calendario ---
    $dias_semana = array('Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom');
    $primer_dia_timestamp = strtotime($primer_dia_mes);
    $dias_en_mes = date('t', $primer_dia_timestamp);
    $dia_semana_primer_dia = date('N', $primer_dia_timestamp);
    $meses_es = array('June'=>'Junio', 'July'=>'Julio', 'August'=>'Agosto');
    $nombre_mes_es = $meses_es[date('F', $primer_dia_timestamp)];

    $html = "<div class='contenedor-calendario'>";
    // --- Navegación ---
    $html .= "<div class='navegacion-calendario'>";
    $mes_anterior_nombre = isset($meses_es[date('F', strtotime("-1 month", $primer_dia_timestamp))]) ? $meses_es[date('F', strtotime("-1 month", $primer_dia_timestamp))] : '';
    $mes_siguiente_nombre = isset($meses_es[date('F', strtotime("+1 month", $primer_dia_timestamp))]) ? $meses_es[date('F', strtotime("+1 month", $primer_dia_timestamp))] : '';
    
    if ($mes > 6) { $html .= "<a href='?mes=".($mes-1)."#calendario'>&lt;&lt; ". $mes_anterior_nombre ."</a>"; } else { $html .= "<div></div>"; }
    $html .= "<h3>" . $nombre_mes_es . " " . $anio . "</h3>";
    if ($mes < 8) { $html .= "<a href='?mes=".($mes+1)."#calendario'>". $mes_siguiente_nombre ." &gt;&gt;</a>"; } else { $html .= "<div></div>"; }
    $html .= "</div>";
    
    $html .= "<table class='tabla-calendario'><thead><tr>";
    foreach ($dias_semana as $dia) { $html .= "<th>{$dia}</th>"; }
    $html .= "</tr></thead><tbody><tr>";

    for ($i = 1; $i < $dia_semana_primer_dia; $i++) { $html .= "<td></td>"; }

    for ($dia_actual = 1; $dia_actual <= $dias_en_mes; $dia_actual++) {
        $fecha_completa = "{$anio}-{$mes}-" . str_pad($dia_actual, 2, '0', STR_PAD_LEFT);
        if (date('N', strtotime($fecha_completa)) == 1 && $dia_actual > 1) { $html .= "</tr><tr>"; }
        
        $html .= "<td><div class='numero-dia'>{$dia_actual}</div><div class='contenido-dia'>";
        
        foreach ($actividades as $act) {
            if ($act['fecha_inicio'] == $fecha_completa) { // [cite: 341, 345, 346]
                $html .= "<a href='activity_details.php?id={$act['id']}' class='tarjeta-actividad inicio'>";
                $html .= "<div class='etiqueta'>Inicio</div>";
                $html .= "<div class='titulo-tarjeta'>".htmlspecialchars($act['titulo'])."</div>";
                $html .= "</a>";
            }
            if ($act['fecha_fin'] == $fecha_completa) { // [cite: 341, 345, 347]
                $html .= "<a href='activity_details.php?id={$act['id']}' class='tarjeta-actividad fin'>";
                $html .= "<div class='etiqueta'>Fin</div>";
                $html .= "<div class='titulo-tarjeta'>".htmlspecialchars($act['titulo'])."</div>";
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

// Obtener el mes de la URL, por defecto Junio (6)
$mes_actual = isset($_GET['mes']) ? intval($_GET['mes']) : 6;
if ($mes_actual < 6 || $mes_actual > 8) { $mes_actual = 6; }

echo generarCalendarioHTML($mes_actual, 2025, $conn);
?>