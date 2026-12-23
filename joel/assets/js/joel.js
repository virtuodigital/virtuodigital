const dialog = document.querySelector('#lightbox');

if (dialog instanceof HTMLDialogElement) {
    const image = dialog.querySelector('img');
    const title = dialog.querySelector('.lightbox-title');

    document.querySelectorAll('.open-photo').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(image instanceof HTMLImageElement) || !(title instanceof HTMLElement)) {
                return;
            }
            image.src = button.getAttribute('data-full') ?? '';
            image.alt = button.getAttribute('data-title') ?? '';
            title.textContent = button.getAttribute('data-title') ?? '';
            dialog.showModal();
        });
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}
