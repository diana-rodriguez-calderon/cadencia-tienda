const avisoCesta = document.querySelector('[data-aviso-cesta]');
const estadoCesta = avisoCesta.querySelector('[data-estado-cesta]');
const enlaceCesta = document.querySelector('[data-cesta]');
let ultimoBoton;
let temporizadorCesta;

avisoCesta.querySelector('[data-seguir]')?.addEventListener('click', () => {
    avisoCesta.hidden = true;
    ultimoBoton?.focus({ preventScroll: true });
});

document.querySelectorAll('[data-agregar]').forEach(formulario => {
    formulario.addEventListener('submit', async evento => {
        evento.preventDefault();
        const boton = formulario.querySelector('button[type="submit"]');
        if (boton.disabled) return;

        ultimoBoton = boton;
        boton.disabled = true;
        avisoCesta.hidden = false;
        estadoCesta.textContent = '';
        try {
            const respuesta = await fetch(formulario.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(formulario)
            });
            if (!respuesta.ok) throw new Error();
            const resultado = await respuesta.json();
            const contador = enlaceCesta.querySelector(".contador-carrito");
            const cantidad = Math.max(Number(contador.textContent), resultado.cantidad);
            enlaceCesta.classList.add('carrito-activo');
            clearTimeout(temporizadorCesta);
            temporizadorCesta = setTimeout(() => {
                enlaceCesta.classList.remove('carrito-activo');
            }, 3000);
            contador.textContent = cantidad;
            enlaceCesta.setAttribute('aria-label', enlaceCesta.dataset.etiqueta + ' (' + cantidad + ')');
            estadoCesta.textContent = estadoCesta.dataset.exito;
        } catch {
            estadoCesta.textContent = estadoCesta.dataset.error;
        } finally {
            boton.disabled = false;
        }
    });
});
