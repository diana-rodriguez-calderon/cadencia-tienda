const textoVisor = (es, en) => document.documentElement.lang === 'en' ? en : es;
const movimientoReducido = matchMedia('(prefers-reduced-motion: reduce)');
let detenerGiroActivo;

document.querySelectorAll('[data-visor]').forEach((visor) => {
    const foto = visor.querySelector('.visor-foto');
    const portada = foto.querySelector('img');
    let rutaPortada = portada.getAttribute('src');
    const controles = visor.querySelector('.visor-controles');
    const estado = visor.querySelector('.visor-estado');
    const girar = visor.querySelector('[data-girar]');
    const nombre = visor.dataset.producto;
    if (visor.dataset.video) {
        prepararVideo(visor, foto, estado, nombre);
        return;
    }

    const angulos = [textoVisor('Frontal', 'Front'), textoVisor('Tres cuartos', 'Three-quarter'), textoVisor('Lateral', 'Side'), textoVisor('Reverso', 'Back')];
    // Regresa por los mismos ángulos para que el bucle no salte del reverso al frente.
    const recorrido = [0, 1, 2, 3, 2, 1];
    let vista = 0;
    let paso = 0;
    let temporizador;
    let transicion;
    let carga;

    function mostrar(indice, animar = false) {
        const anterior = vista;
        vista = (indice + angulos.length) % angulos.length;
        transicion?.cancel();
        visor.dataset.vista = vista;
        foto.dataset.anterior = anterior;
        portada.alt = nombre + ' · ' + angulos[vista];
        estado.textContent = angulos[vista] + ' · ' + (vista + 1) + textoVisor(' de ', ' of ') + angulos.length;
        if (animar && anterior !== vista) {
            transicion = foto.querySelector('.visor-transicion').animate(
                [{ opacity: 1 }, { opacity: 0 }],
                { duration: 1000, easing: 'ease-in-out' }
            );
        }
    }

    function detener() {
        clearInterval(temporizador);
        temporizador = undefined;
        delete visor.dataset.girando;
        girar.textContent = textoVisor('Girar', 'Rotate');
        foto.setAttribute('aria-label', textoVisor('Girar ', 'Rotate ') + nombre);
        estado.setAttribute('aria-live', 'polite');
        if (detenerGiroActivo === detener) detenerGiroActivo = undefined;
    }

    function iniciar() {
        detenerGiroActivo?.();
        if (movimientoReducido.matches) {
            return;
        }

        detenerGiroActivo = detener;
        visor.dataset.girando = '';
        girar.textContent = textoVisor('Pausar', 'Pause');
        foto.setAttribute('aria-label', textoVisor('Pausar giro de ', 'Pause rotation for ') + nombre);
        estado.setAttribute('aria-live', 'off');
        paso = recorrido.indexOf(vista);

        function avanzar() {
            paso = (paso + 1) % recorrido.length;
            mostrar(recorrido[paso], true);
        }

        let pendientes = recorrido.length;
        temporizador = setInterval(() => {
            avanzar();
            pendientes--;
            if (pendientes === 0) detener();
        }, 1200);
    }

    function seleccionar() {
        if (temporizador) {
            detener();
            return;
        }

        // Una selección posterior cancela también el arranque de una vista que siga cargando.
        detenerGiroActivo?.();
        if (carga?.complete && carga.naturalWidth) {
            portada.src = carga.src;
            controles.hidden = false;
            estado.hidden = false;
            mostrar(vista);
            iniciar();
            return;
        }
        detenerGiroActivo = detener;
        if (carga) return;

        const solicitud = new Image();
        carga = solicitud;
        estado.hidden = false;
        estado.textContent = textoVisor('Cargando vistas…', 'Loading views…');
        solicitud.onload = () => {
            if (carga !== solicitud) return;
            const capa = document.createElement('span');
            capa.className = 'visor-transicion';
            capa.setAttribute('aria-hidden', 'true');
            capa.append(carga);
            foto.append(capa);
            if (detenerGiroActivo !== detener) return;
            portada.src = carga.src;
            controles.hidden = false;
            mostrar(0);
            if (detenerGiroActivo === detener) iniciar();
        };
        solicitud.onerror = () => {
            if (carga !== solicitud) return;
            if (detenerGiroActivo === detener) detener();
            carga = undefined;
            estado.textContent = textoVisor('No se pudieron cargar las vistas. Pulsa la foto para reintentar.', 'Could not load the views. Press the photo to retry.');
        };
        solicitud.src = visor.dataset.hoja;
    }

    prepararAmpliacion(visor, foto, nombre, () => {
        detener();
        transicion?.cancel();
        vista = 0;
        delete visor.dataset.vista;
        portada.src = rutaPortada;
        portada.alt = nombre;
        controles.hidden = true;
        estado.hidden = true;
    });

    const zona = visor.closest('[data-producto-color]');
    const selector = zona?.querySelector('[data-selector-color]');
    selector?.addEventListener('change', () => {
        const opcion = selector.selectedOptions[0];
        detener();
        transicion?.cancel();
        carga = undefined;
        foto.querySelector('.visor-transicion')?.remove();
        visor.dataset.hoja = opcion.dataset.hoja;
        rutaPortada = opcion.dataset.foto;
        portada.src = rutaPortada;
        portada.alt = nombre + ' · ' + opcion.textContent.trim();
        vista = 0;
        delete visor.dataset.vista;
        const enlace = zona.querySelector('[data-enlace-producto]');
        if (enlace) {
            const url = new URL(enlace.href);
            url.searchParams.set('color', opcion.value);
            enlace.href = url.href;
        }
    });

    foto.addEventListener('click', seleccionar);
    girar.addEventListener('click', seleccionar);
    visor.querySelector('[data-anterior]').addEventListener('click', () => {
        detener();
        mostrar(vista - 1);
    });
    visor.querySelector('[data-siguiente]').addEventListener('click', () => {
        detener();
        mostrar(vista + 1);
    });
    movimientoReducido.addEventListener('change', (evento) => {
        if (evento.matches) {
            detener();
            transicion?.cancel();
        }
    });
});


function prepararVideo(visor, foto, estado, nombre) {
    const video = document.createElement('video');
    video.className = 'visor-video';
    video.muted = true;
    video.loop = false;
    video.defaultPlaybackRate = 0.65;
    video.playsInline = true;
    video.setAttribute('aria-hidden', 'true');
    video.hidden = true;
    foto.append(video);
    let seleccionado = false;

    function detener() {
        seleccionado = false;
        video.pause();
        foto.setAttribute('aria-label', textoVisor('Girar ', 'Rotate ') + nombre);
        if (!estado.hidden) estado.textContent = textoVisor('Giro pausado.', 'Rotation paused.');
        if (detenerGiroActivo === detener) detenerGiroActivo = undefined;
    }

    prepararAmpliacion(visor, foto, nombre, () => {
        detener();
        video.hidden = true;
        if (video.readyState) video.currentTime = 0;
        delete visor.dataset.clipVisible;
        estado.hidden = true;
    });
    video.addEventListener('ended', detener);

    foto.addEventListener('click', async () => {
        if (seleccionado) {
            detener();
            return;
        }

        detenerGiroActivo?.();
        if (movimientoReducido.matches) return;
        detenerGiroActivo = detener;
        seleccionado = true;
        estado.hidden = false;
        estado.textContent = textoVisor('Cargando giro…', 'Loading rotation…');
        foto.setAttribute('aria-label', textoVisor('Pausar giro de ', 'Pause rotation for ') + nombre);
        if (!video.hasAttribute('src')) video.src = visor.dataset.video;
        try {
            await video.play();
            if (seleccionado) {
                video.hidden = false;
                visor.dataset.clipVisible = '';
                estado.textContent = textoVisor('Giro en reproducción. Pulsa la imagen para pausar.', 'Rotation playing. Press the image to pause.');
            }
        } catch {
            if (seleccionado) {
                detener();
                estado.textContent = textoVisor('No se pudo reproducir el giro. Pulsa la imagen para reintentar.', 'Could not play the rotation. Press the image to retry.');
            }
        }
    });
    movimientoReducido.addEventListener('change', (evento) => {
        if (evento.matches && seleccionado) detener();
    });
}


function prepararAmpliacion(visor, foto, nombre, alCerrar) {
    const dialogo = document.createElement('dialog');
    dialogo.className = 'visor-ampliado';
    dialogo.setAttribute('aria-label', nombre);

    const cabecera = document.createElement('header');
    const titulo = document.createElement('h2');
    titulo.textContent = nombre;
    const cerrar = document.createElement('button');
    cerrar.type = 'button';
    cerrar.textContent = textoVisor('Cerrar', 'Close');
    cerrar.autofocus = true;
    cabecera.append(titulo, cerrar);
    dialogo.append(cabecera);

    const miniatura = foto.querySelector('img').cloneNode();
    miniatura.className = 'foto-producto';
    miniatura.alt = '';
    foto.setAttribute('aria-label', textoVisor('Ver en grande: ', 'Enlarge: ') + nombre);
    foto.setAttribute('aria-haspopup', 'dialog');
    const indicacion = foto.querySelector('.visor-indicacion');
    if (indicacion) indicacion.textContent = textoVisor('Ampliar', 'Enlarge');

    foto.addEventListener('click', () => {
        if (dialogo.open) return;
        miniatura.src = foto.querySelector('img').src;
        visor.replaceWith(miniatura);
        document.body.append(dialogo);
        dialogo.append(visor);
        dialogo.showModal();
        foto.removeAttribute('aria-haspopup');
    });
    cerrar.addEventListener('click', () => dialogo.close());
    dialogo.addEventListener('close', () => {
        alCerrar();
        miniatura.replaceWith(visor);
        dialogo.remove();
        foto.setAttribute('aria-haspopup', 'dialog');
        foto.setAttribute('aria-label', textoVisor('Ver en grande: ', 'Enlarge: ') + nombre);
        foto.focus({ preventScroll: true });
    });
}
