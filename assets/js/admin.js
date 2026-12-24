document.querySelectorAll('.file-input').forEach((input) => {
    input.addEventListener('change', () => {
        const label = document.querySelector(`[data-file-name-for="${input.id}"]`);
        if (!(label instanceof HTMLElement) || !(input instanceof HTMLInputElement)) {
            return;
        }
        label.textContent = input.files && input.files[0] ? input.files[0].name : 'Ningún archivo elegido';
    });
});
