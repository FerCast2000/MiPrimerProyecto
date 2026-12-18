/**
 * Punto de entrada JavaScript.
 * Gestiona la demostración de Fetch API sin recargar la página.
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const apiButton = document.querySelector('#apiButton');
    const apiStatus = document.querySelector('#apiStatus');
    const apiResult = document.querySelector('#apiResult');

    // Si la vista no contiene la demostración, no ejecutamos esta funcionalidad.
    if (!apiButton || !apiStatus || !apiResult) return;

    apiButton.addEventListener('click', async () => {
        apiButton.disabled = true;
        apiStatus.textContent = 'Consultando el servidor…';
        apiResult.textContent = 'Cargando…';

        try {
            // La ruta es relativa a la raíz de esta plantilla.
            const response = await fetch('api/ejemplo.php', {
                method: 'GET',
                headers: { 'Accept': 'application/json' }
            });

            if (!response.ok) {
                throw new Error(`El servidor respondió con estado ${response.status}.`);
            }

            const data = await response.json();
            apiStatus.textContent = 'Respuesta recibida correctamente.';
            // textContent evita interpretar la respuesta como HTML.
            apiResult.textContent = JSON.stringify(data, null, 2);
        } catch (error) {
            apiStatus.textContent = 'No fue posible completar la consulta.';
            apiResult.textContent = error.message;
        } finally {
            apiButton.disabled = false;
        }
    });
});
