// Vytvorené s pomocou AI
/** Volania servera pre komentáre (POST). */
class CommentApi {
    async post(url, data) {
        const response = await fetch(url, {method: 'POST', body: new URLSearchParams(data)});
        if (!response.ok) {
            throw new Error('Server vrátil chybu ' + response.status);
        }
        return response.json();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const section = document.querySelector('.comments[data-add-url]');
    if (!section) return; // sme na inej stránke

    const api = new CommentApi();
    const form = section.querySelector('.comment-form');
    const errorBox = section.querySelector('.comment-error');
    const list = section.querySelector('.comment-list');
    const counter = section.querySelector('.comment-count');
    const emptyMessage = section.querySelector('.no-comments');
    const MAX_LENGTH = 1000;

    function showError(message) {
        if (!errorBox) return;
        errorBox.textContent = message;
        errorBox.hidden = message === '';
    }

    function updateCount() {
        const count = list.querySelectorAll('.comment').length;
        counter.textContent = count;
        emptyMessage.hidden = count > 0;
    }

    /** Vytvorí kartu komentára; text sa vkladá cez textContent, takže je chránený proti XSS. */
    function createComment(comment) {
        const article = document.createElement('article');
        article.className = 'comment';
        article.dataset.commentId = comment.id;

        const meta = document.createElement('p');
        meta.className = 'comment-meta';
        const author = document.createElement('strong');
        author.textContent = comment.author;
        meta.append(author, ' · ' + comment.createdAt);

        const text = document.createElement('p');
        text.className = 'comment-text';
        text.textContent = comment.text;

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn comment-delete';
        button.textContent = 'Zmazať';

        const edit = document.createElement('button');
        edit.type = 'button';
        edit.className = 'btn comment-edit';
        edit.textContent = 'Upraviť';

        article.append(meta, text, edit, ' ', button);
        return article;
    }

    if (form) {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            const textarea = form.elements.text;
            const text = textarea.value.trim();

            if (text === '') {
                showError('Komentár nemôže byť prázdny.');
                return;
            }
            if (text.length > MAX_LENGTH) {
                showError('Komentár môže mať najviac ' + MAX_LENGTH + ' znakov.');
                return;
            }
            showError('');

            try {
                const data = await api.post(section.dataset.addUrl, {bookId: section.dataset.bookId, text});
                if (!data.ok) {
                    showError(data.error);
                    return;
                }
                list.prepend(createComment(data.comment)); // najnovší hore
                textarea.value = '';
                updateCount();
            } catch (error) {
                console.error(error);
                showError('Komentár sa nepodarilo pridať.');
            }
        });
    }

    /** Mazanie komentára (delegovanie udalosti funguje aj pre nové komentáre). */
    list.addEventListener('click', async (event) => {
        const button = event.target.closest('.comment-delete');
        if (!button) return;
        if (!confirm('Naozaj chceš zmazať tento komentár?')) return;

        const article = button.closest('.comment');
        try {
            await api.post(section.dataset.deleteUrl, {id: article.dataset.commentId});
            article.remove();
            updateCount();
        } catch (error) {
            console.error(error);
            alert('Komentár sa nepodarilo zmazať.');
        }
    });

    /** Úprava komentára: text sa dočasne nahradí poľom, druhý klik uloží. */
    list.addEventListener('click', async (event) => {
        const button = event.target.closest('.comment-edit');
        if (!button) return;

        const article = button.closest('.comment');
        const text = article.querySelector('.comment-text');
        let textarea = article.querySelector('textarea');

        if (!textarea) {
            textarea = document.createElement('textarea');
            textarea.rows = 3;
            textarea.maxLength = MAX_LENGTH;
            textarea.value = text.textContent;
            textarea.style.width = '100%';
            text.after(textarea);
            text.hidden = true;
            button.textContent = 'Uložiť';
            textarea.focus();
            return;
        }

        try {
            const data = await api.post(section.dataset.updateUrl, {id: article.dataset.commentId, text: textarea.value});
            if (!data.ok) {
                alert(data.error);
                return;
            }
            text.textContent = data.text;
            text.hidden = false;
            textarea.remove();
            button.textContent = 'Upraviť';
        } catch (error) {
            console.error(error);
            alert('Komentár sa nepodarilo upraviť.');
        }
    });
});