<?php
// /nexus/forgot_password.php
include('includes/header.php');

$error_general = '';
$nombre_usuario = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $respuesta = trim($_POST['respuesta_seguridad']);

    if (empty($nombre_usuario) || empty($respuesta)) {
        $error_general = 'Todos los campos son obligatorios.';
    } else {
        $query = "SELECT id, respuesta_seguridad, estado FROM usuarios WHERE nombre_usuario = '" . mysqli_real_escape_string($conn, $nombre_usuario) . "'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $usuario = mysqli_fetch_assoc($result);
            if ($usuario['estado'] === 'temporal') {
                $error_general = 'Aún no has iniciado sesión por primera vez. No puedes usar esta función.';
            } elseif (sha1($respuesta) === $usuario['respuesta_seguridad']) {
                // Respuesta correcta: autorizar el reseteo
                $_SESSION['usuario_id_para_reset'] = $usuario['id'];
                header('Location: reset_password.php');
                exit();
            } else {
                $error_general = 'La respuesta de seguridad es incorrecta.';
            }
        } else {
            $error_general = 'El nombre de usuario no existe.';
        }
    }
}
?>
<div class="contenedor-formulario">
    <h1 class="titulo-formulario">Recuperar Contraseña</h1>
    <h2 class="subtitulo-formulario">Sigue los pasos para restablecerla</h2>

    <?php if ($error_general): ?>
        <div class="mensaje-aviso-general"><?php echo $error_general; ?></div>
    <?php endif; ?>

    <form id="forgot-password-form" action="forgot_password.php" method="POST" novalidate>
        <div class="campo-grupo" style="display: flex; align-items: center; gap: 10px;">
            <div style="flex-grow: 1;">
                <label for="nombre_usuario">Nombre de usuario</label>
                <input type="text" id="nombre_usuario" name="nombre_usuario" class="campo-input" value="<?php echo htmlspecialchars($nombre_usuario); ?>" required>
            </div>
            <button type="button" id="validar-usuario-btn" class="boton" style="width: auto; margin-top: 25px; padding: 12px;">Validar</button>
        </div>
        <div id="mensaje-validacion-usuario" class="mensaje-error"></div>

        <div class="campo-grupo">
            <label for="pregunta_seguridad_texto">Pregunta de seguridad</label>
            <input type="text" id="pregunta_seguridad_texto" class="campo-input" disabled value="Valida tu usuario para ver la pregunta.">
        </div>

        <div class="campo-grupo">
            <label for="respuesta_seguridad">Tu respuesta</label>
            <input type="text" id="respuesta_seguridad" name="respuesta_seguridad" class="campo-input" disabled required>
        </div>

        <button type="submit" id="enviar-btn" class="boton" disabled>Enviar</button>
    </form>
</div>

<?php include('includes/footer.php'); ?>