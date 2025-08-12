<?php
// /nexus/ajax/validate_user.php
header('Content-Type: application/json');
// Usamos @ para evitar errores si config.php ya fue incluido en otro lado
@require_once('../config.php');

$response = array('success' => false);

if (isset($_POST['nombre_usuario'])) {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    
    $query = "SELECT pregunta_seguridad, estado FROM usuarios WHERE nombre_usuario = '" . mysqli_real_escape_string($conn, $nombre_usuario) . "'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $usuario = mysqli_fetch_assoc($result);
        if ($usuario['estado'] === 'temporal') {
            $response['message'] = 'Este usuario aún no ha iniciado sesión por primera vez. No puede usar esta función.';
        } else {
            $response['success'] = true;
            $response['pregunta'] = $usuario['pregunta_seguridad'];
        }
    } else {
        $response['message'] = 'El nombre de usuario no fue encontrado.';
    }
} else {
    $response['message'] = 'No se proporcionó un nombre de usuario.';
}

echo json_encode($response);
?>