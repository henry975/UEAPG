// /nexus/js/main.js (VERSIÓN FINAL COMPLETA)
document.addEventListener('DOMContentLoaded', function() {
    
    // --- Lógica para el formulario de Olvidé mi Contraseña ---
    const forgotPasswordForm = document.getElementById('forgot-password-form');
    if (forgotPasswordForm) {
        const validarBtn = document.getElementById('validar-usuario-btn');
        const userInput = document.getElementById('nombre_usuario');
        const preguntaText = document.getElementById('pregunta_seguridad_texto');
        const respuestaInput = document.getElementById('respuesta_seguridad');
        const enviarBtn = document.getElementById('enviar-btn');
        const mensajeVal = document.getElementById('mensaje-validacion-usuario');

        validarBtn.addEventListener('click', function() {
            const nombreUsuario = userInput.value.trim();
            if (nombreUsuario === '') {
                mensajeVal.textContent = 'Por favor, ingresa un nombre de usuario.';
                return;
            }
            
            mensajeVal.textContent = 'Validando...';
            const params = 'nombre_usuario=' + encodeURIComponent(nombreUsuario);

            const xhr = new XMLHttpRequest();
            xhr.open('POST', 'ajax/validate_user.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.status === 200) {
                    try {
                        const response = JSON.parse(this.responseText);
                        if (response.success) {
                            preguntaText.value = response.pregunta;
                            respuestaInput.disabled = false;
                            enviarBtn.disabled = false;
                            mensajeVal.textContent = ''; // Limpiar mensaje
                            respuestaInput.focus(); // Poner el cursor en el campo de respuesta
                        } else {
                            mensajeVal.textContent = response.message || 'Error al validar el usuario.';
                            respuestaInput.disabled = true;
                            enviarBtn.disabled = true;
                        }
                    } catch (e) {
                         mensajeVal.textContent = 'Error inesperado del servidor. Inténtalo de nuevo.';
                    }
                } else {
                    mensajeVal.textContent = 'Error de conexión con el servidor.';
                }
            };
            xhr.send(params);
        });
    }
    // --- Lógica para Horarios Dinámicos en 'crear_actividad' ---
    const agregarBtn = document.getElementById('agregar-horario-btn');
    if (agregarBtn) {
        const contenedorHorarios = document.getElementById('contenedor-horarios');
        agregarBtn.addEventListener('click', function() {
            if (contenedorHorarios.children.length < 5) {
                const nuevaFila = document.createElement('div');
                nuevaFila.className = 'fila-horario';
                nuevaFila.innerHTML = `
                    <input type="text" name="dias_sesion[]" placeholder="Día (ej: Martes)" class="campo-input">
                    <input type="text" name="hora_sesion[]" placeholder="Hora (ej: 09:00 - 10:30)" class="campo-input">
                    <button type="button" class="boton-eliminar-horario">x</button>
                `;
                contenedorHorarios.appendChild(nuevaFila);
            } else {
                alert("Puedes agregar un máximo de 5 horarios.");
            }
        });
        contenedorHorarios.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('boton-eliminar-horario')) {
                e.target.parentElement.remove();
            }
        });
    }

    // --- Lógica para el Sistema de Notificaciones ---
    const notifIcon = document.getElementById('notif-icon');
    if (notifIcon) {
        const notifCounter = document.getElementById('notif-count');
        const notifPanel = document.getElementById('notif-panel');

        function fetchNotifications() {
            const xhr = new XMLHttpRequest();
            xhr.open('GET', 'ajax/notifications.php?mode=fetch', true);
            xhr.onload = function() {
                if (this.status === 200) {
                    const data = JSON.parse(this.responseText);
                    // Actualizar contador
                    if (data.unread_count > 0) {
                        notifCounter.textContent = data.unread_count;
                        notifCounter.style.display = 'block';
                    } else {
                        notifCounter.style.display = 'none';
                    }
                    // Llenar panel
                    let html = '';
                    if (data.list && data.list.length > 0) {
                        data.list.forEach(function(notif) {
                            html += '<div class="notificacion-item"><p>' + notif.mensaje + '</p><span>' + notif.fecha_creacion + '</span></div>';
                        });
                    } else {
                        html = '<div class="notificacion-item"><p>No hay notificaciones.</p></div>';
                    }
                    notifPanel.innerHTML = html;
                }
            };
            xhr.send();
        }

        notifIcon.addEventListener('click', function() {
            const isVisible = notifPanel.style.display === 'block';
            if (isVisible) {
                notifPanel.style.display = 'none';
                sessionStorage.setItem('notifPanelOpen', 'false');
            } else {
                notifPanel.style.display = 'block';
                sessionStorage.setItem('notifPanelOpen', 'true');
                
                if (notifCounter.textContent > 0) {
                    // Marcar como leídas
                    const xhrMarkRead = new XMLHttpRequest();
                    xhrMarkRead.open('GET', 'ajax/notifications.php?mode=mark_read', true);
                    xhrMarkRead.onload = function() {
                        if (this.status === 200) {
                            notifCounter.style.display = 'none';
                        }
                    };
                    xhrMarkRead.send();
                }
            }
        });

        // Al cargar CUALQUIER página, revisamos el estado guardado
        if (sessionStorage.getItem('notifPanelOpen') === 'true') {
            notifPanel.style.display = 'block';
        }
        
        // Cargar notificaciones al inicio y periódicamente
        fetchNotifications();
        setInterval(fetchNotifications, 30000);
    }
});