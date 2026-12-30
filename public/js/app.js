// The browser talks only to our PHP endpoints, never to the public API.
const form = document.querySelector('#searchForm');
const query = document.querySelector('#query');
const button = document.querySelector('#searchButton');
const results = document.querySelector('#results');
const status = document.querySelector('#status');
const count = document.querySelector('#count');

function makeElement(tag, text, className) {
    const element = document.createElement(tag);
    element.textContent = text;
    if (className) element.className = className;
    return element;
}

function showBook(book) {
    const card = document.createElement('article');
    card.className = 'book-card';

    const meta = document.createElement('div');
    meta.className = 'book-meta';
    meta.append(
        makeElement('span', book.year === null ? 'Year unknown' : 'First published: ' + book.year),
        makeElement('span', book.editions === null ? 'Editions unknown' : 'Editions: ' + book.editions)
    );

    card.append(makeElement('h3', book.title), makeElement('p', book.author, 'author'), meta);

    if (book.url && /^https:\/\/openlibrary\.org\/works\/OL\d+W$/.test(book.url)) {
        const link = makeElement('a', 'View book on Open Library');
        link.href = book.url;
        link.target = '_blank';
        link.rel = 'noopener noreferrer';
        card.append(link);
    }

    results.append(card);
}

async function searchBooks() {
    if (button.disabled) return;

    results.replaceChildren();
    count.hidden = true;
    status.hidden = false;
    status.className = 'status';
    status.textContent = 'Searching books…';
    results.setAttribute('aria-busy', 'true');
    button.disabled = true;
    button.textContent = 'Searching…';

    try {
        const params = new URLSearchParams({ q: query.value.trim() });
        const response = await fetch('api/books.php?' + params, { cache: 'no-store' });
        const data = await response.json();

        if (!response.ok) throw new Error(data.error || 'The server could not load books.');

        count.textContent = data.total.toLocaleString() + ' matches · ' + data.books.length + ' shown';
        count.hidden = false;
        if (data.books.length === 0) {
            status.textContent = 'No books found. Try a different title or author.';
        } else {
            status.hidden = true;
            data.books.forEach(showBook);
        }
    } catch (error) {
        status.className = 'status error';
        status.textContent = error instanceof SyntaxError
            ? 'The server did not return a valid response. Please try again.'
            : error.message;
    } finally {
        button.disabled = false;
        button.textContent = 'Search';
        results.setAttribute('aria-busy', 'false');
    }
}

form.addEventListener('submit', event => {
    event.preventDefault();
    searchBooks();
});

fetch('api/health.php', { cache: 'no-store' })
    .then(response => response.json())
    .then(data => { document.querySelector('#version').textContent = data.commit; })
    .catch(() => { document.querySelector('#version').textContent = 'unavailable'; });

searchBooks();
