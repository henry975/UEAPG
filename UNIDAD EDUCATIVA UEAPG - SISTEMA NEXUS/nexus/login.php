<?php
// /nexus/login.php
include('includes/header.php');

// Redirigir si ya está logueado
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit();
}

$rol = isset($_GET['rol']) ? $_GET['rol'] : 'estudiante';
$error_general = '';
$nombre_usuario = '';

// Lógica de bloqueo de IP por intentos fallidos
// (Se implementaría aquí con una tabla adicional o cache si fuera requerido)

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $password = trim($_POST['password']);
    $rol_form = $_POST['rol'];

    // Caso especial para el administrador
    if ($nombre_usuario === 'admin' && $password === 'adrian29') {
        $_SESSION['usuario_id'] = 'admin';
        $_SESSION['nombre_usuario'] = 'admin';
        $_SESSION['nombres_completos'] = 'Administrador del Sistema';
        $_SESSION['rol'] = 'admin';
        header('Location: dashboard.php');
        exit();
    }

    // Lógica para usuarios normales
    if (empty($nombre_usuario) || empty($password)) {
        $error_general = 'Por favor, ingrese su usuario y contraseña.';
    } else {
        // Consultar usuario en la BD
        $query = "SELECT id, password, estado, intentos_fallidos, bloqueado_hasta, nombres_completos FROM usuarios WHERE nombre_usuario = '" . mysqli_real_escape_string($conn, $nombre_usuario) . "'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) > 0) {
            $usuario = mysqli_fetch_assoc($result);

            // Verificar si la cuenta está bloqueada
            if ($usuario['estado'] === 'bloqueado' && strtotime($usuario['bloqueado_hasta']) > time()) {
                $tiempo_restante = ceil((strtotime($usuario['bloqueado_hasta']) - time()) / 60);
                $error_general = "Demasiados intentos fallidos. Inténtelo de nuevo en " . $tiempo_restante . " minutos.";
            } else {
                 // Usar sha1 porque password_hash no es compatible con PHP 5.3
                if (sha1($password) === $usuario['password']) {
                    // Éxito: Reiniciar intentos y establecer sesión
                    mysqli_query($conn, "UPDATE usuarios SET intentos_fallidos = 0, bloqueado_hasta = NULL, estado = IF(estado='bloqueado', 'activo', estado) WHERE id = " . $usuario['id']);

                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['nombre_usuario'] = $nombre_usuario;
                    $_SESSION['nombres_completos'] = $usuario['nombres_completos'];
                    $_SESSION['rol'] = $rol_form; // Asignar el rol con el que intenta iniciar sesión

                    // Verificar si es el primer inicio de sesión con contraseña temporal
                    if ($usuario['estado'] === 'temporal') {
                        header('Location: reset_password.php?first_login=true');
                    } else {
                        header('Location: dashboard.php');
                    }
                    exit();
                } else {
                    // Contraseña incorrecta
                    $intentos = $usuario['intentos_fallidos'] + 1;
                    if ($intentos >= 5) {
                        $tiempo_bloqueo = date('Y-m-d H:i:s', time() + 30 * 60);
                        mysqli_query($conn, "UPDATE usuarios SET intentos_fallidos = $intentos, estado = 'bloqueado', bloqueado_hasta = '$tiempo_bloqueo' WHERE id = " . $usuario['id']);
                        $error_general = "Acceso inválido. Su cuenta ha sido bloqueada por 30 minutos.";
                    } else {
                        mysqli_query($conn, "UPDATE usuarios SET intentos_fallidos = $intentos WHERE id = " . $usuario['id']);
                        $error_general = "Acceso inválido. Por favor, inténtelo otra vez.";
                    }
                }
            }
        } else {
            // Usuario no existe
            $error_general = "Acceso inválido. Por favor, inténtelo otra vez.";
        }
    }
}
?>

<div class="contenedor-formulario">
    <h1 class="titulo-formulario">Bienvenido</h1>
    <h2 class="subtitulo-formulario">Iniciar Sesión como <?php echo htmlspecialchars(ucfirst($rol)); ?></h2>

    <?php if ($error_general): ?>
        <div class="mensaje-aviso-general"><?php echo $error_general; ?></div>
    <?php endif; ?>

    <form action="login.php?rol=<?php echo htmlspecialchars($rol); ?>" method="POST" novalidate>
        <input type="hidden" name="rol" value="<?php echo htmlspecialchars($rol); ?>">
        
        <div class="campo-grupo">
            <label for="nombre_usuario">Nombre de usuario</label>
            <input type="text" id="nombre_usuario" name="nombre_usuario" class="campo-input" value="<?php echo htmlspecialchars($nombre_usuario); ?>" required>
        </div>

        <div class="campo-grupo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" class="campo-input" required>
        </div>

        <button type="submit" class="boton">Acceder</button>
    </form>
    
    <p style="margin-top: 20px;">
        <a href="forgot_password.php" class="enlace-secundario">¿Olvidó su contraseña?</a>
    </p>

    <div class="linea-separadora"></div>

    <p>Habilitar acceso</p>
    <a href="register.php" class="enlace-secundario">Registrarse</a>
</div>

<?php include('includes/footer.php'); ?>