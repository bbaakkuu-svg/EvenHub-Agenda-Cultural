/**
 * FLOCK — Agenda Cultural Municipal
 * dom-interactions.js: Vista previa y estimador local de eventos (DWC - RA3)
 */

window.addEventListener('DOMContentLoaded', () => {
    const heroVideo = document.querySelector('[data-hero-video]');
    const heroVideoToggle = document.querySelector('[data-hero-video-toggle]');
    const heroVideoStatus = document.querySelector('[data-hero-video-status]');

    if (heroVideo instanceof HTMLVideoElement
        && heroVideoToggle instanceof HTMLButtonElement
        && heroVideoStatus instanceof HTMLElement) {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        const updateHeroVideoToggle = () => {
            const playing = !heroVideo.paused;
            heroVideoToggle.textContent = playing ? 'Pausar video' : 'Reproducir video';
            heroVideoToggle.setAttribute(
                'aria-label',
                playing ? 'Pausar video de fondo' : 'Reproducir video de fondo'
            );
        };

        const reportHeroVideoFailure = () => {
            heroVideoToggle.hidden = false;
            updateHeroVideoToggle();
            heroVideoStatus.textContent = 'No se pudo reproducir el video de fondo; se muestra la imagen estática.';
            heroVideoStatus.hidden = false;
        };

        const playHeroVideo = () => {
            heroVideo.muted = true;
            heroVideo.play().then(() => {
                heroVideoStatus.textContent = '';
                heroVideoStatus.hidden = true;
                heroVideoToggle.hidden = false;
                updateHeroVideoToggle();
            }).catch(reportHeroVideoFailure);
        };

        const applyMotionPreference = (event) => {
            if (event.matches) {
                heroVideo.pause();
                heroVideoToggle.hidden = true;
                heroVideoStatus.hidden = true;
                return;
            }

            playHeroVideo();
        };

        heroVideoToggle.addEventListener('click', () => {
            if (heroVideo.paused) {
                playHeroVideo();
                return;
            }

            heroVideo.pause();
            heroVideoStatus.hidden = true;
            updateHeroVideoToggle();
        });
        heroVideo.addEventListener('error', reportHeroVideoFailure);

        if (typeof reducedMotion.addEventListener === 'function') {
            reducedMotion.addEventListener('change', applyMotionPreference);
        } else if (typeof reducedMotion.addListener === 'function') {
            reducedMotion.addListener(applyMotionPreference);
        }

        if (!reducedMotion.matches) {
            playHeroVideo();
        }
    }

    let closeActivePreview = null;

    const createElement = (tagName, className, text) => {
        const element = document.createElement(tagName);
        if (className) {
            className.split(/\s+/).filter(Boolean).forEach((classToken) => {
                element.classList.add(classToken);
            });
        }
        if (text !== undefined) {
            element.textContent = text;
        }
        return element;
    };

    const addDetail = (list, label, value) => {
        const item = createElement('div', 'event-preview-detail');
        const term = createElement('dt', '', label);
        const description = createElement('dd', '', value);
        item.appendChild(term);
        item.appendChild(description);
        list.appendChild(item);
    };

    const formatPrice = (amount) => new Intl.NumberFormat('es-ES', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);

    const openPreview = (trigger) => {
        if (closeActivePreview) {
            closeActivePreview();
        }

        const priceValue = trigger.dataset.previewPrice.trim();
        const unitPrice = priceValue === '' ? Number.NaN : Number(priceValue);
        const availableSeats = Number.parseInt(trigger.dataset.previewAvailable, 10);
        const validPrice = Number.isFinite(unitPrice) && unitPrice >= 0;
        const validAvailability = Number.isFinite(availableSeats) && availableSeats >= 0;
        const maxSeats = validAvailability ? Math.min(5, availableSeats) : 0;

        const overlay = createElement('div', 'event-preview-overlay');
        overlay.dataset.previewOverlay = '';

        const dialog = createElement('section', 'event-preview-dialog');
        dialog.setAttribute('role', 'dialog');
        dialog.setAttribute('aria-modal', 'true');
        dialog.setAttribute('aria-labelledby', 'event-preview-title');
        dialog.setAttribute('tabindex', '-1');

        const header = createElement('header', 'event-preview-header');
        const title = createElement('h2', 'h4 fw-bold mb-0', trigger.dataset.previewTitle);
        title.id = 'event-preview-title';
        const closeButton = createElement('button', 'btn btn-outline-secondary event-preview-close', 'Cerrar');
        closeButton.type = 'button';
        closeButton.setAttribute('aria-label', 'Cerrar vista previa');
        header.appendChild(title);
        header.appendChild(closeButton);

        const category = createElement('p', 'text-primary fw-semibold mb-3', trigger.dataset.previewCategory);
        const description = createElement('p', 'mb-3', trigger.dataset.previewDescription);

        const details = createElement('dl', 'event-preview-details');
        addDetail(details, 'Fecha y hora', trigger.dataset.previewDate);
        addDetail(details, 'Lugar', trigger.dataset.previewPlace);
        addDetail(details, 'Plazas disponibles', validAvailability ? String(availableSeats) : 'No disponible');
        addDetail(details, 'Precio por plaza', validPrice
            ? (unitPrice === 0 ? 'Gratuito' : formatPrice(unitPrice))
            : 'No disponible');

        const estimator = createElement('section', 'event-preview-estimator');
        const estimatorHeading = createElement('h3', 'h6 fw-bold', 'Estimación del importe');
        const quantityLabel = createElement('label', 'form-label', 'Número de plazas');
        const quantityInput = createElement('input', 'form-control');
        quantityInput.type = 'number';
        quantityInput.name = 'preview-seat-quantity';
        quantityInput.min = '1';
        quantityInput.max = String(Math.max(1, maxSeats));
        quantityInput.value = '1';
        quantityLabel.htmlFor = 'event-preview-quantity';
        quantityInput.id = 'event-preview-quantity';
        quantityInput.disabled = maxSeats === 0 || !validPrice;

        const total = createElement('p', 'mb-0 mt-3 fw-bold');
        total.setAttribute('aria-live', 'polite');
        const disclaimer = createElement('p', 'form-text mb-0 mt-2', 'Esta estimación no realiza ni confirma una reserva.');

        if (!validAvailability) {
            total.textContent = 'No se pudo comprobar la disponibilidad.';
        } else if (maxSeats === 0) {
            total.textContent = 'No quedan plazas disponibles.';
        } else if (!validPrice) {
            total.textContent = 'No se pudo calcular el precio.';
        } else if (unitPrice === 0) {
            total.textContent = 'Total estimado: Gratuito';
        } else {
            const updateTotal = () => {
                const requestedSeats = Number(quantityInput.value);
                if (!Number.isInteger(requestedSeats) || requestedSeats < 1 || requestedSeats > maxSeats) {
                    total.textContent = 'Introduce una cantidad de plazas entre 1 y ' + maxSeats + '.';
                    return;
                }

                total.textContent = 'Total estimado: ' + formatPrice(unitPrice * requestedSeats);
            };

            quantityInput.addEventListener('input', updateTotal);
            quantityInput.addEventListener('change', () => {
                const requestedSeats = Number(quantityInput.value);
                if (!Number.isInteger(requestedSeats) || requestedSeats < 1 || requestedSeats > maxSeats) {
                    quantityInput.value = '1';
                }
                updateTotal();
            });
            updateTotal();
        }

        estimator.appendChild(estimatorHeading);
        estimator.appendChild(quantityLabel);
        estimator.appendChild(quantityInput);
        estimator.appendChild(total);
        estimator.appendChild(disclaimer);

        dialog.appendChild(header);
        dialog.appendChild(category);
        dialog.appendChild(description);
        dialog.appendChild(details);
        dialog.appendChild(estimator);
        overlay.appendChild(dialog);
        document.body.appendChild(overlay);

        document.body.classList.add('event-preview-open');
        trigger.classList.add('is-preview-active');
        trigger.setAttribute('aria-expanded', 'true');

        const closePreview = () => {
            window.removeEventListener('keydown', handleKeydown);
            if (overlay.parentNode) {
                overlay.parentNode.removeChild(overlay);
            }
            document.body.classList.remove('event-preview-open');
            trigger.classList.remove('is-preview-active');
            trigger.setAttribute('aria-expanded', 'false');
            closeActivePreview = null;
            trigger.focus();
        };

        const handleKeydown = (event) => {
            if (event.key === 'Escape') {
                closePreview();
                return;
            }

            if (event.key === 'Tab') {
                const focusable = dialog.querySelectorAll('button:not([disabled]), input:not([disabled])');
                const first = focusable[0];
                const last = focusable[focusable.length - 1];
                if (!first || !last) {
                    event.preventDefault();
                    dialog.focus();
                } else if (event.shiftKey && (document.activeElement === first || document.activeElement === dialog)) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        };

        closeButton.addEventListener('click', closePreview);
        overlay.addEventListener('click', (event) => {
            if (event.target === overlay) {
                closePreview();
            }
        });
        window.addEventListener('keydown', handleKeydown);
        closeActivePreview = closePreview;
        dialog.focus();
    };

    document.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }

        const trigger = event.target.closest('[data-event-preview]');
        if (trigger) {
            openPreview(trigger);
        }
    });
});
