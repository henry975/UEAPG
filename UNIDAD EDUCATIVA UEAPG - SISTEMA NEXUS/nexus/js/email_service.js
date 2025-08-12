// /nexus/js/email_service.js (VERSIÓN ACTUALIZADA PARA SDK v4)

(function() {
    // La nueva versión (v4) se inicializa pasando la Public Key directamente
    if (typeof EMAILJS_CONFIG !== 'undefined' && EMAILJS_CONFIG.PUBLIC_KEY) {
        emailjs.init({
            publicKey: EMAILJS_CONFIG.PUBLIC_KEY,
        });
        console.log("EmailJS SDK v4 inicializado correctamente.");
    } else {
        console.error('Error Crítico: EMAILJS_CONFIG o la Public Key no están definidos.');
    }
})();

function enviarCorreoRegistro(datos) {
    if (!datos.email || !datos.usuario || !datos.password) {
        console.error("Datos incompletos para enviar el correo.", datos);
        alert("Error interno: Faltan datos para enviar el correo de registro.");
        return;
    }

    const params = {
        nombre_completo: datos.nombres,
        nombre_usuario: datos.usuario,
        password_temporal: datos.password,
        to_email: datos.email 
    };

    console.log("Enviando correo con los siguientes parámetros:", params);

    emailjs.send(EMAILJS_CONFIG.SERVICE_ID, EMAILJS_CONFIG.TEMPLATE_REGISTER, params)
        .then(function(response) {
            console.log('ÉXITO - EmailJS aceptó la solicitud.', { status: response.status, text: response.text });
            alert('Procesando envío de credenciales. Por favor, revisa tu bandeja de entrada y la carpeta de spam en los próximos minutos.');
        })
        .catch(function(error) {
            console.error('FALLO - EmailJS rechazó la solicitud. Error:', error);
            alert('Error al enviar el correo. Por favor, abre la consola (F12) y envía una captura del error al soporte técnico.');
        });
}


function enviarCorreoInscripcion(datos) {
    const params = {
        nombre_estudiante: datos.nombre_estudiante,
        to_email: datos.email,
        titulo_actividad: datos.actividad,
        horarios: datos.horarios
    };

    console.log("Enviando correo de inscripción con:", params);

    emailjs.send(EMAILJS_CONFIG.SERVICE_ID, EMAILJS_CONFIG.TEMPLATE_ENROLLMENT, params)
        .then(function(response) {
            console.log('Correo de inscripción enviado con éxito!', response.status);
        })
        .catch(function(error) {
            console.error('Fallo al enviar correo de inscripción:', error);
        });
}