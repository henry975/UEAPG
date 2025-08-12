<?php
// /nexus/register.php (VERSIÓN CORREGIDA)
include('includes/header.php');

$errors = array();
$success_message = '';
$form_data = array(
    'nombres' => '', 'apellidos' => '', 'email' => '', 'cedula' => '', 'fecha_nacimiento' => ''
);

// Lista de preguntas de seguridad
$preguntas_seguridad = array(
    '1' => '¿Cuál es tu fecha de nacimiento?',
    '2' => '¿Cuál es tu ciudad de nacimiento?',
    '3' => '¿Cuál es tu color favorito?',
    '4' => '¿Cuál es tu comida favorita?'
);
// Seleccionar una pregunta al azar para mostrar en el formulario
$pregunta_key_aleatoria = array_rand($preguntas_seguridad);
$pregunta_texto_aleatoria = $preguntas_seguridad[$pregunta_key_aleatoria];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger y limpiar datos del formulario
    $form_data['nombres'] = trim($_POST['nombres_completos']);
    $form_data['apellidos'] = trim($_POST['apellidos_completos']);
    $form_data['email'] = trim($_POST['direccion_correo']);
    $form_data['cedula'] = trim($_POST['cedula_identidad']);
    $form_data['fecha_nacimiento'] = trim($_POST['fecha_nacimiento']);
    $respuesta_seguridad = trim($_POST['respuesta_seguridad']);
    $pregunta_enviada = trim($_POST['pregunta_seguridad']);

    // --- Validaciones del Servidor ---
    if (empty($form_data['nombres'])) { $errors['nombres'] = 'El nombre es obligatorio.'; }
    if (empty($form_data['apellidos'])) { $errors['apellidos'] = 'El apellido es obligatorio.'; }
    if (empty($form_data['email'])) { $errors['email'] = 'El correo electrónico es obligatorio.'; }
    elseif (!filter_var($form_data['email'], FILTER_VALIDATE_EMAIL)) { $errors['email'] = 'El formato del correo no es válido.'; }
    if (empty($form_data['cedula'])) { $errors['cedula'] = 'La cédula es obligatoria.'; }
    elseif (!is_numeric($form_data['cedula'])) { $errors['cedula'] = 'La cédula solo debe contener números.'; }
    if (empty($form_data['fecha_nacimiento'])) { $errors['fecha_nacimiento'] = 'La fecha de nacimiento es obligatoria.'; }
    if (empty($respuesta_seguridad)) { $errors['respuesta_seguridad'] = 'La respuesta de seguridad es obligatoria.'; }

    // Verificar unicidad de email y cédula
    if (empty($errors)) {
        $query_email = "SELECT id FROM usuarios WHERE email = '" . mysqli_real_escape_string($conn, $form_data['email']) . "'";
        if (mysqli_num_rows(mysqli_query($conn, $query_email)) > 0) {
            $errors['email'] = 'Este correo electrónico ya está registrado.';
        }
        $query_cedula = "SELECT id FROM usuarios WHERE cedula = '" . mysqli_real_escape_string($conn, $form_data['cedula']) . "'";
        if (mysqli_num_rows(mysqli_query($conn, $query_cedula)) > 0) {
            $errors['cedula'] = 'Esta cédula ya está registrada.';
        }
    }

    // Si no hay errores, proceder a crear el usuario
    // CORRECCIÓN: Este bloque 'if' debe contener TODA la lógica de creación y envío
    if (empty($errors)) {
        // Generar usuario y contraseña
        $nombre_usuario = generarNombreUsuarioUnico($conn, $form_data['nombres'], $form_data['apellidos']);
        $password_temporal = generarPasswordTemporal(8);
        $password_hash = sha1($password_temporal);

        // Preparar la inserción en la base de datos
        $sql = sprintf(
            "INSERT INTO usuarios (nombres_completos, apellidos_completos, email, cedula, fecha_nacimiento, nombre_usuario, password, pregunta_seguridad, respuesta_seguridad, estado) VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', 'temporal')",
            mysqli_real_escape_string($conn, $form_data['nombres']),
            mysqli_real_escape_string($conn, $form_data['apellidos']),
            mysqli_real_escape_string($conn, $form_data['email']),
            mysqli_real_escape_string($conn, $form_data['cedula']),
            mysqli_real_escape_string($conn, $form_data['fecha_nacimiento']),
            mysqli_real_escape_string($conn, $nombre_usuario),
            mysqli_real_escape_string($conn, $password_hash),
            mysqli_real_escape_string($conn, $pregunta_enviada),
            mysqli_real_escape_string($conn, sha1($respuesta_seguridad))
        );

        if (mysqli_query($conn, $sql)) {
            $success_message = "Registro exitoso. Revisa tu correo electrónico para ver tus credenciales de acceso.";
            
            // Mostramos la página de éxito al usuario
            echo "<div class='contenedor-formulario'>
                    <div class='mensaje-exito-general'>" . $success_message . "</div>
                    <a href='login.php' class='boton'>Regresar</a>
                  </div>";

            // SCRIPT DIRECTO PARA MÁXIMA COMPATIBILIDAD
            echo "<script type='text/javascript' src='https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js'></script>";
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    try {
                        console.log('Paso 1: Iniciando script de envío directo.');
                        const SERVICE_ID = 'service_j6bhiwd';
                        const TEMPLATE_ID = 'template_ckyqmcw';
                        const PUBLIC_KEY = '2Mv42ICOZyT-p3u3T';
                        const templateParams = {
                            nombre_completo: " . json_encode($form_data['nombres']) . ",
                            nombre_usuario: " . json_encode($nombre_usuario) . ",
                            password_temporal: " . json_encode($password_temporal) . ",
                            to_email: " . json_encode($form_data['email']) . "
                        };
                        console.log('Paso 2: Parámetros listos para la plantilla:', templateParams);
                        console.log('Paso 3: Inicializando EmailJS con Public Key.');
                        emailjs.init({ publicKey: PUBLIC_KEY });
                        console.log('Paso 4: Llamando a emailjs.send() AHORA.');
                        emailjs.send(SERVICE_ID, TEMPLATE_ID, templateParams)
                            .then(function(response) {
                                console.log('Paso 5 - ÉXITO: EmailJS respondió.', response.status, response.text);
                            })
                            .catch(function(error) {
                                console.error('Paso 5 - FALLO: EmailJS devolvió un error.', JSON.stringify(error));
                                alert('Error al enviar el correo. Revisa la consola (F12) para ver el detalle del error.');
                            });
                    } catch (e) {
                        console.error('Error catastrófico en el script:', e);
                        alert('Ocurrió un error inesperado en el script de envío.');
                    }
                });
            </script>";
            
            // Detenemos el script de PHP aquí para que no muestre el formulario de nuevo
            include('includes/footer.php'); // Incluimos el footer para cerrar el HTML
            exit();

        } else {
            $errors['general'] = "Error al registrar el usuario: " . mysqli_error($conn);
        }
    }
} // CORRECCIÓN: Aquí faltaba la llave de cierre para el if ($_SERVER['REQUEST_METHOD'] === 'POST')

?>

<div class="contenedor-formulario">
    <?php if (!empty($success_message)): ?>
        <div class="mensaje-exito-general">
            <?php echo $success_message; ?>
        </div>
        <a href="login.php" class="boton">Regresar</a>
    <?php else: ?>
        <h1 class="titulo-formulario">Registrarse</h1>
        <h2 class="subtitulo-formulario">Crea tu cuenta en Nexus</h2>
        
        <?php if (!empty($errors['general'])): ?>
            <div class="mensaje-aviso-general"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <form id="registro-form" action="register.php" method="POST" novalidate>
            <div class="campo-grupo">
                <label for="nombres_completos">Nombres completos</label>
                <input type="text" id="nombres_completos" name="nombres_completos" class="campo-input" value="<?php echo htmlspecialchars($form_data['nombres']); ?>" required>
                <?php if (isset($errors['nombres'])): ?><div class="mensaje-error"><?php echo $errors['nombres']; ?></div><?php endif; ?>
            </div>
            
            <div class="campo-grupo">
                <label for="apellidos_completos">Apellidos completos</label>
                <input type="text" id="apellidos_completos" name="apellidos_completos" class="campo-input" value="<?php echo htmlspecialchars($form_data['apellidos']); ?>" required>
                <?php if (isset($errors['apellidos'])): ?><div class="mensaje-error"><?php echo $errors['apellidos']; ?></div><?php endif; ?>
            </div>

            <div class="campo-grupo">
                <label for="direccion_correo">Dirección de correo</label>
                <input type="email" id="direccion_correo" name="direccion_correo" class="campo-input" value="<?php echo htmlspecialchars($form_data['email']); ?>" required>
                <?php if (isset($errors['email'])): ?><div class="mensaje-error"><?php echo $errors['email']; ?></div><?php endif; ?>
            </div>

            <div class="campo-grupo">
                <label for="cedula_identidad">Cédula de identidad</label>
                <input type="text" id="cedula_identidad" name="cedula_identidad" class="campo-input" value="<?php echo htmlspecialchars($form_data['cedula']); ?>" required>
                <?php if (isset($errors['cedula'])): ?><div class="mensaje-error"><?php echo $errors['cedula']; ?></div><?php endif; ?>
            </div>

            <div class="campo-grupo">
                <label for="fecha_nacimiento">Fecha de nacimiento</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" class="campo-input" value="<?php echo htmlspecialchars($form_data['fecha_nacimiento']); ?>" required>
                <?php if (isset($errors['fecha_nacimiento'])): ?><div class="mensaje-error"><?php echo $errors['fecha_nacimiento']; ?></div><?php endif; ?>
            </div>

            <div class="linea-separadora"></div>

            <div class="campo-grupo">
                <label for="respuesta_seguridad">Pregunta de seguridad</label>
                <p style="font-size: 0.9rem; color: #6c757d; margin-top: -5px; margin-bottom: 10px;"><?php echo htmlspecialchars($pregunta_texto_aleatoria); ?></p>
                <input type="hidden" name="pregunta_seguridad" value="<?php echo htmlspecialchars($pregunta_texto_aleatoria); ?>">
                <input type="text" id="respuesta_seguridad" name="respuesta_seguridad" class="campo-input" placeholder="Tu respuesta secreta" required>
                <p style="font-size: 0.8rem; color: #6c757d; margin-top: 5px;">Esta pregunta se usará para verificar tu identidad si olvidas tu contraseña.</p>
                <?php if (isset($errors['respuesta_seguridad'])): ?><div class="mensaje-error"><?php echo $errors['respuesta_seguridad']; ?></div><?php endif; ?>
            </div>

            <button type="submit" class="boton">Enviar</button>
        </form>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>