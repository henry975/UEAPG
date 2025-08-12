<?php
// /nexus/includes/functions.php

/**
 * Genera un nombre de usuario único basado en nombres y apellidos.
 * Verifica en la base de datos para evitar duplicados.
 *
 * @param mysqli $conn Conexión a la base de datos.
 * @param string $nombres Nombres del usuario.
 * @param string $apellidos Apellidos del usuario.
 * @return string El nombre de usuario único generado.
 */
function generarNombreUsuarioUnico($conn, $nombres, $apellidos) {
    // Tomar las iniciales de los dos primeros nombres
    $nombres_array = explode(' ', strtolower($nombres));
    $iniciales = substr($nombres_array[0], 0, 1);
    if (isset($nombres_array[1])) {
        $iniciales .= substr($nombres_array[1], 0, 1);
    }

    // Tomar el primer apellido
    $apellidos_array = explode(' ', strtolower($apellidos));
    $primer_apellido = $apellidos_array[0];

    $base_usuario = $iniciales . $primer_apellido;
    $usuario_final = $base_usuario;
    $contador = 2;

    // Bucle para asegurar la unicidad 
    while (true) {
        $query = "SELECT id FROM usuarios WHERE nombre_usuario = '" . mysqli_real_escape_string($conn, $usuario_final) . "'";
        $result = mysqli_query($conn, $query);
        if (mysqli_num_rows($result) == 0) {
            break; // El usuario es único
        }
        $usuario_final = $base_usuario . $contador;
        $contador++;
    }

    return $usuario_final;
}

/**
 * Genera una contraseña temporal aleatoria.
 *
 * @param int $longitud Longitud de la contraseña.
 * @return string La contraseña generada.
 */
function generarPasswordTemporal($longitud = 10) {
    $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    for ($i = 0; $i < $longitud; $i++) {
        $password .= $caracteres[rand(0, strlen($caracteres) - 1)];
    }
    return $password;
}

/**
 * Valida la fortaleza de una contraseña.
 * Mínimo 8 caracteres, una mayúscula, una minúscula y un número.
 *
 * @param string $password La contraseña a validar.
 * @return bool True si es válida, false si no.
 */
function validarFortalezaPassword($password) {
    if (strlen($password) < 8) return false;
    if (!preg_match('/[A-Z]/', $password)) return false;
    if (!preg_match('/[a-z]/', $password)) return false;
    if (!preg_match('/[0-9]/', $password)) return false;
    if (preg_match('/[^A-Za-z0-9]/', $password)) return false; // No admite caracteres especiales 
    return true;
}
?>