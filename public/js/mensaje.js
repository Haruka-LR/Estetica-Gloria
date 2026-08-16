const contactForm = document.getElementById('contactForm');

if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const loader = document.getElementById('fullScreenLoader');
        const loaderContent = loader.querySelector('.loader-content');
        const loaderText = document.getElementById('loaderText');
        const spinner = loaderContent.querySelector('.spinner');

        // 1. Mostrar la animación de carga
        loader.classList.add('active');

        // 2. Obtener datos del formulario
        const nombre = document.getElementById('nombre').value;
        const telefono = document.getElementById('telefono').value;
        const mensaje = document.getElementById('mensaje').value;

        const formData = new FormData(this);

        // 3. Enviar datos al controlador PHP en segundo plano
        // Usamos ../app/... para salir de 'public' y entrar a 'app'
        fetch('../app/Controladores/ContactoController.php', {
            method: 'POST',
            body: formData
        })
        .catch(error => console.error('Error al guardar en servidor:', error));

        // 4. Transición a estado de "Mensaje Enviado" después de 1.5 segundos
        setTimeout(() => {
            // Cambiar spinner por Checkmark de éxito
            spinner.className = 'checkmark';
            spinner.innerHTML = '✓';
            loaderText.textContent = '¡Solicitud enviada! Redirigiendo a WhatsApp...';

            // 5. Redirigir a WhatsApp después de 1.2 segundos
            setTimeout(() => {
                const numeroOwner = '525540115893';
                
                // Texto formateado para WhatsApp
                const textoMensaje = `¡Hola! Me gustaría solicitar información Para un Corte de Cabello.%0A%0A` +
                                     `*Nombre:* ${encodeURIComponent(nombre)}%0A` +
                                     `*Teléfono:* ${encodeURIComponent(telefono)}%0A` +
                                     `*Servicio/Duda:* ${encodeURIComponent(mensaje)}`;

                const urlWhatsapp = `https://wa.me/${numeroOwner}?text=${textoMensaje}`;
                
                // Abrir WhatsApp y ocultar loader
                window.open(urlWhatsapp, '_blank');
                loader.classList.remove('active');
                
                // Resetear animación y formulario para la próxima vez
                setTimeout(() => {
                    spinner.className = 'spinner';
                    spinner.innerHTML = '';
                    loaderText.textContent = 'Enviando mensaje...';
                    contactForm.reset();
                }, 500);

            }, 1200);

        }, 1500);
    });
}