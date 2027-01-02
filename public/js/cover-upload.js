// Vytvorené s pomocou AI
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('cover');
    const errorBox = document.getElementById('cover-error');
    if (!input || !errorBox) return; // sme na inej stránke

    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_SIZE = 2 * 1024 * 1024; // 2 MB

    input.addEventListener('change', () => {
        errorBox.hidden = true;
        const file = input.files[0];
        if (!file) return;

        let message = '';
        if (!ALLOWED_TYPES.includes(file.type)) {
            message = 'Obálka musí byť obrázok vo formáte JPG, PNG alebo WebP.';
        } else if (file.size > MAX_SIZE) {
            message = 'Obálka môže mať najviac 2 MB.';
        }

        if (message !== '') {
            input.value = ''; // nevhodný súbor sa neodošle
            errorBox.textContent = message;
            errorBox.hidden = false;
        }
    });
});