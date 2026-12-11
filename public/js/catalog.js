/**
 * Dynamický katalóg kníh: živé vyhľadávanie, filtrovanie podľa autora a triedenie
 * bez načítania stránky. Dáta berie z BookController::search() ako JSON.
 */

/** Komunikácia so serverom. */
class CatalogApi {
    constructor(url) {
        this.url = url; // napr. "?c=book&a=search"
    }

    async fetchBooks(params) {
        const query = new URLSearchParams(params).toString();
        const response = await fetch(`${this.url}&${query}`);
        if (!response.ok) {
            throw new Error('Server vrátil chybu ' + response.status);
        }
        return response.json();
    }
}

/** Vykresľovanie riadkov tabuľky do DOM. */
class CatalogView {
    constructor(tbody, emptyMessage, counter, deleteUrl) {
        this.tbody = tbody;
        this.emptyMessage = emptyMessage;
        this.counter = counter;
        this.deleteUrl = deleteUrl;
    }

    showLoading() {
        this.tbody.style.opacity = '0.5';
    }

    render(books) {
        this.tbody.style.opacity = '1';
        this.tbody.replaceChildren(...books.map(book => this.createRow(book)));
        this.emptyMessage.hidden = books.length > 0;
        this.counter.textContent = 'Nájdených kníh: ' + books.length;
    }

    createRow(book) {
        const row = document.createElement('tr');

        const titleCell = document.createElement('td');
        const link = document.createElement('a');
        link.className = 'book-link';
        link.href = book.detailUrl;
        link.textContent = book.title; // textContent chráni pred XSS
        titleCell.appendChild(link);
        row.appendChild(titleCell);

        [book.author, book.year, book.pages, book.description].forEach(text => {
            const cell = document.createElement('td');
            cell.textContent = text;
            row.appendChild(cell);
        });
        if (this.deleteUrl) {
            row.appendChild(this.createActions(book));
        }
        return row;
    }

    createActions(book) {
        const cell = document.createElement('td');
        cell.className = 'actions';

        const edit = document.createElement('a');
        edit.className = 'btn';
        edit.href = book.editUrl;
        edit.textContent = 'Upraviť';

        const form = document.createElement('form');
        form.method = 'post';
        form.action = this.deleteUrl;
        form.innerHTML = '<input type="hidden" name="id"><button type="submit" class="btn">Zmazať</button>';
        form.querySelector('[name=id]').value = book.id;

        cell.append(edit, form);
        return cell;
    }
}

/** Spracovanie udalostí filtra a prepojenie API s výpisom. */
class CatalogFilter {
    constructor(form, api, view) {
        this.form = form;
        this.api = api;
        this.view = view;
        this.timer = null;
        this.requestId = 0;
        this.bindEvents();
    }

    bindEvents() {
        this.form.querySelector('[name=q]').addEventListener('input', () => this.debounce());
        this.form.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', () => this.update());
        });
        this.form.addEventListener('submit', event => {
            event.preventDefault();
            this.update();
        });
        document.getElementById('filter-clear').addEventListener('click', () => this.clear());
    }

    /** Počká 300 ms po poslednom stlačení klávesu, aby sa server nevolal pri každom písmene. */
    debounce() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.update(), 300);
    }

    clear() {
        this.form.querySelector('[name=q]').value = '';
        this.form.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        this.update();
    }

    getParams() {
        const params = {};
        for (const [key, value] of new FormData(this.form).entries()) {
            if (value && key !== 'c') { // "c" je skrytý údaj pre fungovanie bez JS
                params[key] = value;
            }
        }
        return params;
    }

    /** Zapíše filter do adresy, aby po obnovení stránky ostal zachovaný. */
    syncUrl(params) {
        const url = new URL(window.location.href);
        ['q', 'authorId', 'sort'].forEach(key => {
            if (params[key]) {
                url.searchParams.set(key, params[key]);
            } else {
                url.searchParams.delete(key);
            }
        });
        history.replaceState(null, '', url);
    }

    async update() {
        const params = this.getParams();
        const id = ++this.requestId; // zahodí odpovede, ktoré prídu v zlom poradí
        this.view.showLoading();
        try {
            const books = await this.api.fetchBooks(params);
            if (id !== this.requestId) return;
            this.view.render(books);
            this.syncUrl(params);
        } catch (error) {
            console.error(error);
            this.view.render([]);
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('filter-form');
    if (!form) return; // na iných stránkach nerobí nič

    new CatalogFilter(
        form,
        new CatalogApi(form.dataset.searchUrl),
        new CatalogView(
            document.getElementById('book-list'),
            document.getElementById('empty-message'),
            document.getElementById('result-count'),
            form.dataset.deleteUrl
        )
    );
});