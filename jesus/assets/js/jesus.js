const dialog = document.querySelector('#lightbox');

if (dialog instanceof HTMLDialogElement) {
    const image = dialog.querySelector('img');
    const title = dialog.querySelector('.lightbox-title');
    const caption = dialog.querySelector('.lightbox-caption');

    document.querySelectorAll('.open-photo').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(image instanceof HTMLImageElement) || !(title instanceof HTMLElement) || !(caption instanceof HTMLElement)) {
                return;
            }
            image.src = button.getAttribute('data-full') ?? '';
            image.alt = button.getAttribute('data-title') ?? '';
            title.textContent = button.getAttribute('data-title') ?? '';
            caption.textContent = button.getAttribute('data-caption') ?? '';
            dialog.showModal();
        });
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}
