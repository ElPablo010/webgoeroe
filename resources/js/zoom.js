// Afbeelding groot tonen in een venster. Sluiten: kruisje, Escape of een klik naast het beeld.
export function initZoom() {
    let dialog;

    const build = () => {
        dialog = document.createElement('dialog');
        dialog.className = 'ks-lightbox';
        dialog.setAttribute('aria-label', 'Vergrote afbeelding');
        dialog.innerHTML = '<button type="button" aria-label="Sluiten">&times;</button><div><img alt=""></div>';
        dialog.addEventListener('click', (event) => {
            if (event.target.tagName !== 'IMG') dialog.close();
        });
        dialog.addEventListener('close', () => {
            document.documentElement.style.overflow = '';
        });
        document.body.append(dialog);
    };

    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-zoom]');
        if (!button) return;
        if (!dialog) build();

        const image = dialog.querySelector('img');
        image.src = button.dataset.zoom || button.parentElement.querySelector('img').src;
        image.alt = button.dataset.zoomAlt || '';
        document.documentElement.style.overflow = 'hidden';
        dialog.showModal();
        dialog.querySelector('div').scrollLeft = 0;
    });
}
