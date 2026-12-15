const campana = document.querySelector('[data-campana-navidad]');
if (campana) {
    const movimientoReducido = matchMedia('(prefers-reduced-motion: reduce)');
    const detener = () => campana.setAttribute('data-pausa', '');
    if (!movimientoReducido.matches) {
        campana.removeAttribute('data-pausa');
        setTimeout(detener, 4800);
    }
    movimientoReducido.addEventListener('change', evento => {
        if (evento.matches) detener();
    });
}
