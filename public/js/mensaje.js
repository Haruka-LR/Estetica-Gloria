/**
 * Script de Contacto - Estética Gloria
 * Valida el formulario, muestra confirmación visual y redirige a WhatsApp.
 */

const contactForm = document.getElementById('contactForm');

if (contactForm) {
    let isSubmitting = false;

    contactForm.addEventListener('submit', function (event) {
        event.preventDefault();
        if (isSubmitting) return;

        const nombreInput = document.getElementById('nombre');
        const telefonoInput = document.getElementById('telefono');
        const mensajeInput = document.getElementById('mensaje');

        const nombre = nombreInput ? nombreInput.value.trim() : '';
        const telefono = telefonoInput ? telefonoInput.value.trim() : '';
        const mensaje = mensajeInput ? mensajeInput.value.trim() : '';

        if (!nombre || !telefono || !mensaje) {
            contactForm.reportValidity();
            return;
        }

        const loader = document.getElementById('fullScreenLoader');
        const loaderText = document.getElementById('loaderText');
        const spinner = loader ? loader.querySelector('.spinner, .checkmark') : null;

        isSubmitting = true;

        if (loader) {
            loader.classList.add('active');
            loader.setAttribute('aria-hidden', 'false');
        }

        const numeroOwner = '525540115893';
        const textoPlano = [
            '¡Hola! Me gustaría solicitar información sobre sus servicios en Estética Gloria.',
            '',
            `*Nombre:* ${nombre}`,
            `*Teléfono:* ${telefono}`,
            `*Servicio/Duda:* ${mensaje}`
        ].join('\n');

        const urlWhatsapp = `https://wa.me/${numeroOwner}?text=${encodeURIComponent(textoPlano)}`;

        setTimeout(() => {
            if (spinner) {
                spinner.className = 'checkmark';
                spinner.textContent = '✓';
            }
            if (loaderText) {
                loaderText.textContent = '¡Solicitud lista! Redirigiendo a WhatsApp...';
            }

            setTimeout(() => {
                const openedWindow = window.open(urlWhatsapp, '_blank', 'noopener,noreferrer');
                if (!openedWindow) {
                    window.location.href = urlWhatsapp;
                }

                if (loader) {
                    loader.classList.remove('active');
                    loader.setAttribute('aria-hidden', 'true');
                }

                setTimeout(() => {
                    if (spinner) {
                        spinner.className = 'spinner';
                        spinner.textContent = '';
                    }
                    if (loaderText) {
                        loaderText.textContent = 'Enviando mensaje...';
                    }
                    contactForm.reset();
                    isSubmitting = false;
                }, 400);
            }, 900);
        }, 1000);
    });
}
