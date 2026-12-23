document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('formAsignar');
    if (!form) return;

    const BASE_URL = document.body.dataset.baseUrl;

    const idNave = document.getElementById('idNave');
    const piloto = document.getElementById('piloto');
    const destino = document.getElementById('destino');
    const btnAsignar = document.getElementById('btnAsignar');
    const mensajeAsignar = document.getElementById('mensajeAsignar');

    function mostrarErrorCampo(campo, texto) {
        const el = document.querySelector(`[data-error-for="${campo}"]`);
        if (el) el.textContent = texto;
    }

    function limpiarErrores() {
        document.querySelectorAll('.field-error').forEach((el) => {
            el.textContent = '';
        });
    }

    function validar() {
        let valido = true;
        limpiarErrores();

        if (!idNave.value) {
            mostrarErrorCampo('idNave', 'Debe seleccionar una nave.');
            valido = false;
        }

        const nombrePiloto = piloto.value.trim();
        if (!nombrePiloto) {
            mostrarErrorCampo('piloto', 'El piloto es obligatorio.');
            valido = false;
        } else if (nombrePiloto.length > 50) {
            mostrarErrorCampo('piloto', 'Máximo 50 caracteres.');
            valido = false;
        }

        const nombreDestino = destino.value.trim();
        if (!nombreDestino) {
            mostrarErrorCampo('destino', 'El destino es obligatorio.');
            valido = false;
        } else if (nombreDestino.length > 50) {
            mostrarErrorCampo('destino', 'Máximo 50 caracteres.');
            valido = false;
        }

        return valido;
    }

    idNave.addEventListener('change', validar);
    piloto.addEventListener('input', validar);
    destino.addEventListener('input', validar);

    function mostrarMensaje(texto, esError) {
        mensajeAsignar.textContent = texto;
        mensajeAsignar.className = `alert ${esError ? 'alert-danger' : 'alert-success'}`;
        mensajeAsignar.style.display = 'block';
    }

    function habilitarBoton(habilitado) {
        btnAsignar.disabled = !habilitado;
        btnAsignar.textContent = habilitado ? 'Asignar Misión' : 'Asignando...';
    }

    form.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        if (!validar()) {
            return;
        }

        const naveSeleccionada = idNave.options[idNave.selectedIndex].text;
        const pilotoValor = piloto.value.trim();
        const destinoValor = destino.value.trim();

        const confirmado = confirm(
            `¿Confirma asignar la misión a "${naveSeleccionada}"?\nPiloto: ${pilotoValor}\nDestino: ${destinoValor}`
        );
        if (!confirmado) return;

        habilitarBoton(false);

        try {
            const respuesta = await fetch(`${BASE_URL}/naves/asignarSubmit`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    idNave: idNave.value,
                    piloto: pilotoValor,
                    destino: destinoValor,
                }),
            });

            const datos = await respuesta.json();

            if (datos.success) {
                mostrarMensaje(`${datos.message} Redirigiendo a la consulta de naves...`, false);
                setTimeout(() => {
                    window.location.href = `${BASE_URL}/naves/index`;
                }, 1200);
            } else {
                mostrarMensaje(datos.message || 'No se pudo asignar la misión.', true);
                habilitarBoton(true);
            }
        } catch (error) {
            mostrarMensaje('Error de conexión con el servidor. Intenta nuevamente.', true);
            habilitarBoton(true);
        }
    });
});
