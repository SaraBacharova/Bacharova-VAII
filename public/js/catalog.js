// Vytvorené s pomocou AI
/**
 * Dynamický katalóg kníh: živé vyhľadávanie, filtrovanie podľa autora a žánru, triedenie
 * a stránkovanie bez načítania stránky. Dáta berie z BookController::search() ako JSON.
 */

/** Komunikácia so serverom. */
class CatalogApi {
    constructor(url) {
        this.url = url; // napr. "?c=book&a=search"
    }

    /** Vráti objekt {books, total, page, pages}. */
    async fetchBooks(params) {
        const query = new URLSearchParams(params).toString();
        const response = await fetch(`${this.url}&${query}`);
        if (!response.ok) {
            throw new Error('Server vrátil chybu ' + response.status);
        }
        return response.json();
    }
}

/** Vykresľovanie riadkov tabuľky a stránkovania do DOM. */
class CatalogView {
    constructor(tbody, emptyMessage, counter, deleteUrl, pagination) {
        this.tbody = tbody;
        this.emptyMessage = emptyMessage;
        this.counter = counter;
        this.deleteUrl = deleteUrl;
        this.pagination = pagination;
    }

    showLoading() {
        this.tbody.style.opacity = '0.5';
    }

    render(data) {
        this.tbody.style.opacity = '1';
        this.tbody.replaceChildren(...data.books.map(book => this.createRow(book)));
        this.emptyMessage.hidden = data.books.length > 0;
        this.counter.textContent = 'Nájdených kníh: ' + data.total;
        this.renderPagination(data.page, data.pages);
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
        form.addEventListener('submit', event => {
            if (!confirm('Naozaj zmazať knihu?')) event.preventDefault();
        });
        form.innerHTML = '<input type="hidden" name="id"><button type="submit" class="btn">Zmazať</button>';
        form.querySelector('[name=id]').value = book.id;

        cell.append(edit, form);
        return cell;
    }

    /** Odkazy na stránky: predchádzajúca, čísla (aktuálna je bez odkazu) a ďalšia. */
    renderPagination(page, pages) {
        this.pagination.replaceChildren();
        this.pagination.hidden = pages <= 1;
        if (pages <= 1) return;

        const add = (label, target, active = false) => {
            const element = document.createElement(active ? 'span' : 'a');
            element.textContent = label;
            if (active) {
                element.className = 'active';
            } else {
                element.href = '#';
                element.dataset.page = target;
            }
            this.pagination.appendChild(element);
        };

        if (page > 1) add('« Predchádzajúca', page - 1);
        for (let i = 1; i <= pages; i++) {
            add(String(i), i, i === page);
        }
        if (page < pages) add('Ďalšia »', page + 1);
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
        // aktuálna stránka sa preberá z adresy, aby po obnovení ostala zachovaná
        this.page = Number(new URL(window.location.href).searchParams.get('page')) || 1;
        this.bindEvents();
    }

    bindEvents() {
        this.form.querySelector('[name=q]').addEventListener('input', () => this.debounce());
        this.form.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', () => this.changeFilter());
        });
        this.form.addEventListener('submit', event => {
            event.preventDefault();
            this.changeFilter();
        });
        document.getElementById('filter-clear').addEventListener('click', () => this.clear());

        // klik na odkaz stránkovania (delegovanie, lebo sa odkazy vykresľujú znova)
        this.view.pagination.addEventListener('click', event => {
            const link = event.target.closest('a[data-page]');
            if (!link) return;
            event.preventDefault();
            this.goToPage(Number(link.dataset.page));
        });
    }

    /** Počká 300 ms po poslednom stlačení klávesu, aby sa server nevolal pri každom písmene. */
    debounce() {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.changeFilter(), 300);
    }

    /** Pri zmene filtra sa vždy začína od prvej stránky. */
    changeFilter() {
        this.page = 1;
        this.update();
    }

    goToPage(page) {
        this.page = page;
        this.update();
    }

    clear() {
        this.form.querySelector('[name=q]').value = '';
        this.form.querySelectorAll('select').forEach(select => {
            select.selectedIndex = 0;
        });
        this.changeFilter();
    }

    getParams() {
        const params = {};
        for (const [key, value] of new FormData(this.form).entries()) {
            if (value && key !== 'c') { // "c" je skrytý údaj pre fungovanie bez JS
                params[key] = value;
            }
        }
        if (this.page > 1) {
            params.page = this.page;
        }
        return params;
    }

    /** Zapíše filter do adresy, aby po obnovení stránky ostal zachovaný. */
    syncUrl(params) {
        const url = new URL(window.location.href);
        ['q', 'authorId', 'genreId', 'sort', 'page'].forEach(key => {
            if (params[key]) {
                url.searchParams.set(key, params[key]);
            } else {
                url.searchParams.delete(key);
            }
        });
        history.replaceState(null, '', url);
    }

    async update() {
        const id = ++this.requestId; // zahodí odpovede, ktoré prídu v zlom poradí
        this.view.showLoading();
        try {
            const data = await this.api.fetchBooks(this.getParams());
            if (id !== this.requestId) return;
            this.page = data.page; // server mohol stránku upraviť, ak bola mimo rozsahu
            this.view.render(data);
            this.syncUrl(this.getParams());
        } catch (error) {
            console.error(error);
            this.view.render({books: [], total: 0, page: 1, pages: 1});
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
            form.dataset.deleteUrl,
            document.getElementById('pagination')
        )
    );
});