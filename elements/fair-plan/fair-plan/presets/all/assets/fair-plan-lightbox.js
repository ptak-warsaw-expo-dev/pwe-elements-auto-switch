(() => {
    'use strict';
    if (window.pweFairPlanLightboxLoaded) return;
    window.pweFairPlanLightboxLoaded = true;

    const selector = '.pwe-fair-plan__zoom[data-pwe-plan-src]';
    const lockClass = 'pwe-fair-plan-lightbox-open';
    const isPL = /^pl(?:-|_|$)/i.test(document.documentElement.lang);
    const text = isPL ? {
        gallery: 'Galeria planów targów', close: 'Zamknij podgląd', prev: 'Poprzednie zdjęcie',
        next: 'Następne zdjęcie', loading: 'Ładowanie zdjęcia…', error: 'Nie udało się wczytać zdjęcia.'
    } : {
        gallery: 'Trade fair plan gallery', close: 'Close preview', prev: 'Previous image',
        next: 'Next image', loading: 'Loading image…', error: 'The image could not be loaded.'
    };

    let dialog, stage, closeButton, prevButton, nextButton, counter, status;
    let items = [], index = 0, opener = null, currentImage = null, touch = null, wasLocked = false;

    function showImage(nextIndex) {
        index = (nextIndex + items.length) % items.length;
        prevButton.hidden = nextButton.hidden = items.length < 2;
        counter.textContent = `${index + 1} / ${items.length}`;
        status.textContent = text.loading;
        status.hidden = false;

        const image = new Image();
        currentImage = image;
        image.className = 'pwe-fair-plan-lightbox__image';
        image.alt = items[index].querySelector('img')?.alt || text.gallery;
        image.decoding = 'async';
        image.draggable = false;
        image.hidden = true;

        image.onload = () => {
            if (currentImage !== image || !dialog.open) return;
            image.hidden = false;
            status.hidden = true;
        };

        image.onerror = () => {
            if (currentImage !== image || !dialog.open) return;
            status.textContent = text.error;
            status.hidden = false;
        };

        stage.replaceChildren(image);
        image.src = items[index].dataset.pwePlanSrc;
    }

    function createDialog() {
        dialog = document.createElement('dialog');
        dialog.className = 'pwe-fair-plan-lightbox';
        dialog.setAttribute('aria-label', text.gallery);
        dialog.innerHTML = `
            <button type="button" class="pwe-fair-plan-lightbox__control pwe-fair-plan-lightbox__close" autofocus><span aria-hidden="true">&times;</span></button>
            <button type="button" class="pwe-fair-plan-lightbox__control pwe-fair-plan-lightbox__prev"><span aria-hidden="true">&#8249;</span></button>
            <div class="pwe-fair-plan-lightbox__stage"></div>
            <button type="button" class="pwe-fair-plan-lightbox__control pwe-fair-plan-lightbox__next"><span aria-hidden="true">&#8250;</span></button>
            <span class="pwe-fair-plan-lightbox__counter" aria-live="polite" aria-atomic="true"></span>
            <p class="pwe-fair-plan-lightbox__status" role="status"></p>`;

        document.body.appendChild(dialog);

        stage = dialog.querySelector('.pwe-fair-plan-lightbox__stage');
        closeButton = dialog.querySelector('.pwe-fair-plan-lightbox__close');
        prevButton = dialog.querySelector('.pwe-fair-plan-lightbox__prev');
        nextButton = dialog.querySelector('.pwe-fair-plan-lightbox__next');
        counter = dialog.querySelector('.pwe-fair-plan-lightbox__counter');
        status = dialog.querySelector('.pwe-fair-plan-lightbox__status');

        closeButton.setAttribute('aria-label', text.close);
        prevButton.setAttribute('aria-label', text.prev);
        nextButton.setAttribute('aria-label', text.next);

        closeButton.addEventListener('click', () => dialog.close());
        prevButton.addEventListener('click', () => showImage(index - 1));
        nextButton.addEventListener('click', () => showImage(index + 1));

        dialog.addEventListener('click', event => {
            if (event.target === dialog || event.target === stage) dialog.close();
        });

        dialog.addEventListener('keydown', event => {
            if (!dialog.open || event.altKey || event.ctrlKey || event.metaKey || items.length < 2) return;

            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                showImage(index + (event.key === 'ArrowRight' ? 1 : -1));
            }
        });

        dialog.addEventListener('close', () => {
            if (!wasLocked) document.documentElement.classList.remove(lockClass);
            currentImage = null;
            touch = null;
            stage.replaceChildren();
            if (opener?.isConnected) opener.focus({ preventScroll: true });
        });

        stage.addEventListener('touchstart', event => {
            touch = event.touches.length === 1
                ? { x: event.touches[0].clientX, y: event.touches[0].clientY }
                : null;
        }, { passive: true });

        stage.addEventListener('touchend', event => {
            const start = touch;
            touch = null;

            if (!start || event.touches.length || !event.changedTouches.length || items.length < 2) return;
            if (window.visualViewport && window.visualViewport.scale > 1) return;

            const dx = event.changedTouches[0].clientX - start.x;
            const dy = event.changedTouches[0].clientY - start.y;

            if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                showImage(index + (dx < 0 ? 1 : -1));
            }
        }, { passive: true });

        stage.addEventListener('touchcancel', () => {
            touch = null;
        }, { passive: true });
    }

    document.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;

        const trigger = event.target.closest(selector);
        const gallery = trigger?.closest('.pwe-fair-plan__gallery');

        if (!gallery || dialog?.open) return;
        event.preventDefault();

        if (!window.HTMLDialogElement || typeof HTMLDialogElement.prototype.showModal !== 'function') {
            window.open(trigger.dataset.pwePlanSrc, '_blank', 'noopener,noreferrer');
            return;
        }

        if (!dialog) createDialog();

        items = Array.from(gallery.querySelectorAll(selector));
        opener = trigger;
        wasLocked = document.documentElement.classList.contains(lockClass);

        dialog.showModal();
        document.documentElement.classList.add(lockClass);
        showImage(items.indexOf(trigger));
        closeButton.focus({ preventScroll: true });
    });
})();