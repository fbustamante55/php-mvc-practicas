document.addEventListener('DOMContentLoaded', () => {
    const BASE_URL = document.body.dataset.baseUrl;
    const filtroEstado = document.getElementById('filtroEstado');
    const buscarNombre = document.getElementById('buscarNombre');
    const tablaNaves = document.getElementById('tablaNaves');
    const sinResultados = document.getElementById('sinResultados');
    const mensajeNaves = document.getElementById('mensajeNaves');

    let debounceTimer = null;

    async function cargarNaves() {
        const estado = filtroEstado.value;
        const nombre = buscarNombre.value.trim();

        const params = new URLSearchParams();
        if (estado) params.append('estado', estado);
        if (nombre) params.append('nombre', nombre);

        try {
            const respuesta = await fetch(`${BASE_URL}/naves/buscar?${params.toString()}`);

            if (!respuesta.ok) {
                throw new Error('Respuesta HTTP no exitosa');
            }

            const datos = await respuesta.json();

            if (!datos.success) {
                mostrarMensaje(datos.message || 'Ocurrió un error al consultar las naves.', true);
                return;
            }

            ocultarMensaje();
            renderizarNaves(datos.naves);
        } catch (error) {
            mostrarMensaje('No se pudo conectar con el servidor. Intenta nuevamente.', true);
        }
    }

    function renderizarNaves(naves) {
        tablaNaves.innerHTML = '';

        if (naves.length === 0) {
            sinResultados.style.display = 'block';
            return;
        }
        sinResultados.style.display = 'none';

        naves.forEach((nave) => {
            const fila = document.createElement('tr');

            fila.appendChild(crearCelda(nave.NOMBRENAVE));
            fila.appendChild(crearCelda(nave.MODELO));
            fila.appendChild(crearCelda(nave.CAPACIDAD));
            fila.appendChild(crearCeldaEstado(nave.ESTADO));
            fila.appendChild(crearCelda(nave.PILOTOASIGNADO || '—'));
            fila.appendChild(crearCelda(nave.DESTINO || '—'));
            fila.appendChild(crearCelda(nave.FECHASALIDA || '—'));

            tablaNaves.appendChild(fila);
        });
    }

    function crearCelda(texto) {
        const celda = document.createElement('td');
        celda.textContent = texto;
        return celda;
    }

    function crearCeldaEstado(estado) {
        const celda = document.createElement('td');
        const span = document.createElement('span');
        span.textContent = estado;
        span.className = `badge ${claseEstado(estado)}`;
        celda.appendChild(span);
        return celda;
    }

    function claseEstado(estado) {
        if (estado === 'Disponible') return 'badge-success';
        if (estado === 'En misión') return 'badge-warning';
        return 'badge-secondary';
    }

    function mostrarMensaje(texto, esError) {
        mensajeNaves.textContent = texto;
        mensajeNaves.className = `alert ${esError ? 'alert-danger' : 'alert-success'}`;
        mensajeNaves.style.display = 'block';
    }

    function ocultarMensaje() {
        mensajeNaves.style.display = 'none';
    }

    filtroEstado.addEventListener('change', cargarNaves);

    buscarNombre.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(cargarNaves, 350);
    });
});
