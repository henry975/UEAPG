<?php
// /nexus/reset_password.php
include('includes/header.php');

// Determinar el contexto: primer login o recuperación
$es_primer_login = isset($_GET['first_login']);
$es_recuperacion = isset($_SESSION['usuario_id_para_reset']);

// Seguridad: verificar si el usuario está autorizado para estar aquí
if ($es_primer_login && !isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}
if ($es_recuperacion && !isset($_SESSION['usuario_id_para_reset'])) {
    header('Location: forgot_password.php');
    exit();
}
if (!$es_primer_login && !$es_recuperacion) {
    header('Location: login.php');
    exit();
}

$id_usuario = $es_recuperacion ? $_SESSION['usuario_id_para_reset'] : $_SESSION['usuario_id'];
$error = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nueva_pass = $_POST['nueva_password'];
    $confirm_pass = $_POST['confirmar_password'];

    if (empty($nueva_pass) || empty($confirm_pass)) {
        $error = "Ambos campos son obligatorios.";
    } elseif ($nueva_pass !== $confirm_pass) {
        $error = "Las contraseñas no coinciden.";
    } elseif (!validarFortalezaPassword($nueva_pass)) {
        $error = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número. No se permiten caracteres especiales.";
    } else {
        $password_hash = sha1($nueva_pass);
        $sql = "UPDATE usuarios SET password = '" . mysqli_real_escape_string($conn, $password_hash) . "', estado = 'activo', intentos_fallidos = 0, bloqueado_hasta = NULL WHERE id = " . intval($id_usuario);
        
        if (mysqli_query($conn, $sql)) {
            if ($es_recuperacion) {
                unset($_SESSION['usuario_id_para_reset']);
                $success_message = "Contraseña restablecida. Ahora puedes iniciar sesión.";
            } else {
                $success_message = "Contraseña actualizada. Por favor, vuelve a iniciar sesión.";
                // Destruir la sesión actual para forzar un nuevo login
                session_destroy();
            }
        } else {
            $error = "Error al actualizar la contraseña.";
        }
    }
}
?>

<div class="contenedor-formulario">
    <?php if ($success_message): ?>
        <h1 class="titulo-formulario">¡Éxito!</h1>
        <div class="mensaje-exito-general"><?php echo $success_message; ?></div>
        <a href="login.php" class="boton">Ir a Iniciar Sesión</a>
    <?php else: ?>
        <h1 class="titulo-formulario">
            <?php echo $es_primer_login ? 'Crea tu Nueva Contraseña' : 'Restablecer Contraseña'; ?>
        </h1>
        <h2 class="subtitulo-formulario">
            <?php echo $es_primer_login ? 'Estás usando una contraseña temporal. Por seguridad, elige una nueva.' : 'Ingresa tu nueva contraseña.'; ?>
        </h2>

        <?php if ($error): ?>
            <div class="mensaje-aviso-general"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" novalidate>
            <div class="campo-grupo">
                <label for="nueva_password">Nueva contraseña</label>
                <input type="password" id="nueva_password" name="nueva_password" class="campo-input" required>
            </div>
            <div class="campo-grupo">
                <label for="confirmar_password">Confirmar contraseña</label>
                <input type="password" id="confirmar_password" name="confirmar_password" class="campo-input" required>
            </div>
            <button type="submit" class="boton">Enviar</button>
        </form>
    <?php endif; ?>
</div>

<?php include('includes/footer.php'); ?>