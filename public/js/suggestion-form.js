// Vytvorené s pomocou AI
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('authorId');
    const box = document.getElementById('new-author-box');
    const input = document.getElementById('newAuthor');
    if (!select || !box || !input) return; // sme na inej stránke

    function update() {
        const isOther = select.value === 'other';
        box.hidden = !isOther;
        input.required = isOther;
    }

    select.addEventListener('change', update);
    update(); // správny stav aj po návrate formulára s chybou
});