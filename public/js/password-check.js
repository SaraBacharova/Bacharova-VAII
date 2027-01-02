// Vytvorené s pomocou AI
document.addEventListener('DOMContentLoaded', () => {
    const repeat = document.querySelector('#passwordRepeat, #repeatPassword');
    const password = document.querySelector('#password, #newPassword');
    if (!repeat || !password) return; // sme na inej stránke

    function check() {
        repeat.setCustomValidity(repeat.value === password.value ? '' : 'Heslá sa nezhodujú.');
    }

    password.addEventListener('input', check);
    repeat.addEventListener('input', check);
});