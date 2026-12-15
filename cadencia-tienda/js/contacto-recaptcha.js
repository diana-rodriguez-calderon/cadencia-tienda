const activar = document.getElementById('activar-recaptcha');
const captcha = document.getElementById('captcha-contacto');
const enviar = document.getElementById('enviar-contacto');

activar.addEventListener('click', () => {
    activar.disabled = true;
    const script = document.createElement('script');
    window.cargarCaptchaCadencia = () => {
        window.grecaptcha.render(captcha, {
            sitekey: activar.dataset.sitio,
            callback: () => { enviar.disabled = false; },
            'expired-callback': () => { enviar.disabled = true; },
            'error-callback': () => { enviar.disabled = true; }
        });
        activar.hidden = true;
    };
    script.src = 'https://www.google.com/recaptcha/api.js?render=explicit&onload=cargarCaptchaCadencia&hl='
        + encodeURIComponent(activar.dataset.idioma);
    script.async = true;
    script.onerror = () => { captcha.textContent = activar.dataset.error; };
    document.head.append(script);
}, { once: true });
