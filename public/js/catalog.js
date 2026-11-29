// Dynamické filtrovanie a triedenie katalógu kníh (stránka ?c=catalog).

/**
 * Jedna kniha v katalógu. Údaje sa čítajú z data-atribútov karty <article class="kniha">,
 * ktoré do HTML vypisuje pohľad App/Views/Catalog/index.view.php.
 */
class BookCard {
    constructor(element) {
        this.element = element;
        this.title = element.dataset.title;
        this.author = element.dataset.author;
        this.genre = element.dataset.genre;
        this.year = parseInt(element.dataset.year, 10) || 0;
        this.available = element.dataset.available === '1';
    }

    /** Vyhovuje kniha zadanému hľadaniu a filtrom? */
    matches(filters) {
        const text = (this.title + ' ' + this.author).toLowerCase();
        if (filters.text !== '' && !text.includes(filters.text)) {
            return false;
        }
        if (filters.genre !== '' && this.genre !== filters.genre) {
            return false;
        }
        if (filters.availability === 'available' && !this.available) {
            return false;
        }
        if (filters.availability === 'borrowed' && this.available) {
            return false;
        }
        return true;
    }

    show(visible) {
        this.element.hidden = !visible;
    }
}

/**
 * Ovláda formulár nad zoznamom: hľadanie, filter žánru a dostupnosti, triedenie,
 * počítadlo výsledkov a tlačidlo na vynulovanie filtrov.
 */
class CatalogFilter {
    constructor(form, list, counter, emptyMessage) {
        this.form = form;
        this.list = list;
        this.counter = counter;
        this.emptyMessage = emptyMessage;
        this.cards = Array.from(list.querySelectorAll('.kniha')).map(el => new BookCard(el));

        this.fillGenres();
        this.bindEvents();
        this.update();
    }

    /** Možnosti žánrov sa naplnia podľa kníh, ktoré v katalógu naozaj sú. */
    fillGenres() {
        const select = this.form.elements['genre'];
        const genres = [...new Set(this.cards.map(c => c.genre).filter(g => g !== ''))];
        genres.sort((a, b) => a.localeCompare(b, 'sk'));
        for (const genre of genres) {
            select.add(new Option(genre, genre));
        }
    }

    bindEvents() {
        // pri písaní aj pri zmene výberu sa zoznam prepočíta okamžite
        this.form.addEventListener('input', () => this.update());
        this.form.addEventListener('change', () => this.update());
        // odoslanie formulára by obnovilo stránku, preto sa zablokuje
        this.form.addEventListener('submit', event => event.preventDefault());
        this.form.addEventListener('reset', () => setTimeout(() => this.update(), 0));
    }

    readFilters() {
        return {
            text: this.form.elements['text'].value.trim().toLowerCase(),
            genre: this.form.elements['genre'].value,
            availability: this.form.elements['availability'].value,
            sort: this.form.elements['sort'].value,
        };
    }

    /** Porovnávacia funkcia podľa zvoleného triedenia. */
    comparator(sort) {
        switch (sort) {
            case 'author':
                return (a, b) => a.author.localeCompare(b.author, 'sk');
            case 'year-asc':
                return (a, b) => a.year - b.year;
            case 'year-desc':
                return (a, b) => b.year - a.year;
            default:
                return (a, b) => a.title.localeCompare(b.title, 'sk');
        }
    }

    update() {
        const filters = this.readFilters();
        let visible = 0;

        // zoradenie: karty sa v DOM presunú do nového poradia
        const sorted = [...this.cards].sort(this.comparator(filters.sort));
        for (const card of sorted) {
            this.list.appendChild(card.element);
            const ok = card.matches(filters);
            card.show(ok);
            if (ok) {
                visible++;
            }
        }

        this.counter.textContent = 'Zobrazených kníh: ' + visible + ' z ' + this.cards.length;
        this.emptyMessage.hidden = visible !== 0;
    }
}

/** Pred zmazaním knihy sa používateľa opýta na potvrdenie. */
function confirmDeletes(root) {
    root.addEventListener('submit', event => {
        const form = event.target.closest('form[data-confirm]');
        if (form && !confirm(form.dataset.confirm)) {
            event.preventDefault();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('filter-form');
    if (form) {
        new CatalogFilter(
            form,
            document.getElementById('book-list'),
            document.getElementById('book-counter'),
            document.getElementById('book-empty')
        );
    }
    confirmDeletes(document);
});
