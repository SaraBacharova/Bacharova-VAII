/** Volania servera pre denník (všetko cez POST). */
class DiaryApi {
    async post(url, data) {
        const response = await fetch(url, {method: 'POST', body: new URLSearchParams(data)});
        if (!response.ok) {
            throw new Error('Server vrátil chybu ' + response.status);
        }
        return response.json();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const list = document.querySelector('.book-list[data-status-url]');
    if (!list) return; // sme na inej stránke

    const api = new DiaryApi();

    /** Po zmene stavu karta do tohto zoznamu už nepatrí, takže ju odstránime. */
    list.addEventListener('change', async (event) => {
        const select = event.target.closest('select');
        if (!select) return;
        const card = select.closest('.book');
        try {
            await api.post(list.dataset.statusUrl, {id: card.dataset.entryId, status: select.value});
            card.remove();
            if (!list.querySelector('.book')) {
                window.location.reload(); // prázdny zoznam, view zobrazí pozvánku do katalógu
            }
        } catch (error) {
            console.error(error);
            alert('Zmenu stavu sa nepodarilo uložiť.');
        }
    });

    /** Hodnotenie: klik na hviezdu ho nastaví, klik na tú istú hviezdu ho zruší. */
    async function rate(star) {
        const card = star.closest('.book');
        const rating = star.closest('.rating');
        const value = Number(star.dataset.value);
        const newValue = value === Number(rating.dataset.rating) ? 0 : value;
        try {
            await api.post(list.dataset.ratingUrl, {id: card.dataset.entryId, rating: newValue});
            rating.dataset.rating = newValue;
            rating.setAttribute('aria-label', `Hodnotenie ${newValue} z 5`);
            rating.querySelectorAll('.star').forEach(s => {
                s.textContent = Number(s.dataset.value) <= newValue ? '★' : '☆';
            });
        } catch (error) {
            console.error(error);
            alert('Hodnotenie sa nepodarilo uložiť.');
        }
    }

    list.addEventListener('click', (event) => {
        const star = event.target.closest('.star');
        if (star) rate(star);
    });

    list.addEventListener('keydown', (event) => {
        const star = event.target.closest('.star');
        if (star && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            rate(star);
        }
    });

    /** Poznámka sa uloží po opustení poľa, ak sa zmenila. */
    list.addEventListener('focusin', (event) => {
        if (event.target.matches('textarea')) {
            event.target.dataset.original = event.target.value;
        }
    });

    list.addEventListener('focusout', async (event) => {
        const textarea = event.target.closest('textarea');
        if (!textarea || textarea.value === textarea.dataset.original) return;
        const card = textarea.closest('.book');
        try {
            await api.post(list.dataset.noteUrl, {id: card.dataset.entryId, note: textarea.value});
            textarea.dataset.original = textarea.value;
        } catch (error) {
            console.error(error);
            alert('Poznámku sa nepodarilo uložiť.');
        }
    });

    /** Odstránenie knihy z denníka po potvrdení. */
    list.addEventListener('click', async (event) => {
        const button = event.target.closest('.remove-entry');
        if (!button) return;
        if (!confirm('Naozaj chceš odstrániť túto knihu zo svojho denníka?')) return;

        const card = button.closest('.book');
        try {
            await api.post(list.dataset.removeUrl, {id: card.dataset.entryId});
            card.remove();
            if (!list.querySelector('.book')) {
                window.location.reload(); // prázdny zoznam, view zobrazí pozvánku do katalógu
            }
        } catch (error) {
            console.error(error);
            alert('Knihu sa nepodarilo odstrániť.');
        }
    });
});