<?php
// /nexus/views/crear_actividad.php

// Esta lógica se ejecuta cuando el formulario se envía a sí mismo
$errors = array();
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // (Aquí va toda la lógica PHP de validación y guardado en la base de datos
    // que ya te había proporcionado para el archivo create_activity.php)
    
    // Recopilar datos
    $nombre_docente = trim($_POST['nombre_docente']);
    $titulo = trim($_POST['titulo_actividad']);
    $area = trim($_POST['area']);
    $fecha_inicio = trim($_POST['fecha_inicio']);
    $fecha_fin = trim($_POST['fecha_fin']);
    $descripcion = trim($_POST['descripcion_detallada']);
    $contacto = trim($_POST['contacto']);
    $dias_sesion = isset($_POST['dias_sesion']) ? $_POST['dias_sesion'] : array();
    $horas_sesion = isset($_POST['hora_sesion']) ? $_POST['hora_sesion'] : array();

    // ... (resto de validaciones) ...

    // Validación de la imagen
    $imagen_nombre = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $upload_dir = 'uploads/';
        // ... (resto de la lógica de subida de imagen) ...
        $allowed_types = array('jpg', 'jpeg', 'png', 'gif');
        $file_info = pathinfo($_FILES['imagen']['name']);
        $file_ext = strtolower($file_info['extension']);

        if (in_array($file_ext, $allowed_types)) {
            $imagen_nombre = uniqid('actividad_', true) . '.' . $file_ext;
            if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $upload_dir . $imagen_nombre)) {
                $errors['imagen'] = 'Error al subir la imagen al servidor.';
            }
        } else { $errors['imagen'] = 'Formato de imagen no permitido.'; }
    } else { $errors['imagen'] = 'La imagen es obligatoria.'; }

    if (empty($errors)) {
        // ... (Lógica de inserción en la base de datos que ya tienes) ...
        $organizador_id = $_SESSION['usuario_id'];
        $sql_actividad = sprintf("INSERT INTO actividades (organizador_id, nombre_docente, titulo, area, fecha_inicio, fecha_fin, descripcion, contacto, imagen, estado) VALUES (%d, '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', 'pendiente')",
            intval($organizador_id),
            mysqli_real_escape_string($conn, $nombre_docente),
            mysqli_real_escape_string($conn, $titulo),
            mysqli_real_escape_string($conn, $area),
            mysqli_real_escape_string($conn, $fecha_inicio),
            mysqli_real_escape_string($conn, $fecha_fin),
            mysqli_real_escape_string($conn, $descripcion),
            mysqli_real_escape_string($conn, $contacto),
            mysqli_real_escape_string($conn, $imagen_nombre)
        );
        // ... en views/crear_actividad.php

if (mysqli_query($conn, $sql_actividad)) {
    $actividad_id = mysqli_insert_id($conn);
    // ... (el bucle for para guardar horarios se queda igual) ...
    for ($i = 0; $i < count($dias_sesion); $i++) {
        if (!empty($dias_sesion[$i]) && !empty($horas_sesion[$i])) {
            $sql_horario = sprintf("INSERT INTO horarios_actividad (actividad_id, dias_sesion, hora_sesion) VALUES (%d, '%s', '%s')",
                $actividad_id,
                mysqli_real_escape_string($conn, $dias_sesion[$i]),
                mysqli_real_escape_string($conn, $horas_sesion[$i])
            );
            mysqli_query($conn, $sql_horario);
        }
    }

    // --- LÓGICA DE NOTIFICACIÓN PARA EL ADMINISTRADOR (CORREGIDA) ---
    // Buscamos el ID del primer usuario cuyo rol sea 'admin'
    $sql_admin = "SELECT id FROM usuarios WHERE rol = 'admin' LIMIT 1";
    $res_admin = mysqli_query($conn, $sql_admin);
    if ($admin = mysqli_fetch_assoc($res_admin)) {
        $admin_id = $admin['id'];
        $organizador_nombre = $_SESSION['nombres_completos'];
        $mensaje_admin = "La actividad '" . htmlspecialchars($titulo) . "' fue propuesta por " . htmlspecialchars($organizador_nombre) . " y requiere aprobación.";
        
        $sql_notif_admin = sprintf("INSERT INTO notificaciones (usuario_id, mensaje, fecha_creacion) VALUES (%d, '%s', NOW())",
            intval($admin_id),
            mysqli_real_escape_string($conn, $mensaje_admin)
        );
        mysqli_query($conn, $sql_notif_admin);
    }
    // --- FIN DE LA LÓGICA DE NOTIFICACIÓN ---

    $success_message = "¡Actividad enviada! Tu propuesta será revisada por un administrador.";
} else { 
    $errors['general'] = "Error al guardar la actividad: " . mysqli_error($conn); 
}
    }
}
?>

<div class="panel-dashboard">
    <h2 class="titulo-vista">Crear Nueva Actividad</h2>
    <p>Completa el siguiente formulario para proponer una nueva actividad extracurricular.</p>
    
    <?php if (!empty($success_message)): ?>
        <div class="mensaje-exito-general"><?php echo $success_message; ?></div>
    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="mensaje-aviso-general">
                <?php foreach($errors as $error) { echo "<p style='margin:0;'>" . $error . "</p>"; } ?>
            </div>
        <?php endif; ?>
        
        <form action="dashboard.php?page=crear_actividad" method="POST" enctype="multipart/form-data">
            
            <div class="campo-grupo">
                <label for="titulo_actividad">Título de la Actividad</label>
                <input type="text" id="titulo_actividad" name="titulo_actividad" class="campo-input" required>
            </div>
             <div class="campo-grupo">
                <label for="nombre_docente">Nombre del Docente/Organizador</label>
                <input type="text" id="nombre_docente" name="nombre_docente" class="campo-input" required>
            </div>
            <div class="campo-grupo">
                <label for="area">Área/Categoría</label>
                <select id="area" name="area" class="campo-input">
                    <option>Deportes</option>
                    <option>Artes y Cultura</option>
                    <option>Académicas</option>
                    <option>Tecnología</option>
                    <option>Idiomas</option>
                </select>
            </div>
            <div class="campo-grupo">
                <label for="descripcion_detallada">Descripción Detallada</label>
                <textarea id="descripcion_detallada" name="descripcion_detallada" class="campo-input" rows="5"></textarea>
            </div>
             <div class="campo-grupo">
                <label for="fecha_inicio">Fecha de Inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="campo-input">
            </div>
             <div class="campo-grupo">
                <label for="fecha_fin">Fecha de Fin</label>
                <input type="date" id="fecha_fin" name="fecha_fin" class="campo-input">
            </div>
             <div class="campo-grupo">
                <label for="contacto">Contacto (Teléfono o Email)</label>
                <input type="text" id="contacto" name="contacto" class="campo-input">
            </div>
            <div class="campo-grupo">
                <label for="imagen">Imagen Representativa</label>
                <input type="file" id="imagen" name="imagen" class="campo-input" accept="image/*" required>
            </div>
            <div class="linea-separadora"></div>
            
            <h4>Horarios y Días de Asistencia</h4>
            <div id="contenedor-horarios">
                <div class="fila-horario">
                    <input type="text" name="dias_sesion[]" placeholder="Día (ej: Lunes)" class="campo-input">
                    <input type="text" name="hora_sesion[]" placeholder="Hora (ej: 17:00 - 18:30)" class="campo-input">
                </div>
            </div>
            <button type="button" id="agregar-horario-btn" class="boton-secundario">+ Añadir otro horario</button>
            <br><br>
            <button type="submit" class="boton">Enviar para Aprobación</button>
        </form>
    <?php endif; ?>
</div>