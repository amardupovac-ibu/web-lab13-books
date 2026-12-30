# Book Finder — IT 2001 Lab 13

<!-- Replace amardupovac-ibu in BOTH parts of the badge with your real GitHub username. -->
[![CI](https://github.com/amardupovac-ibu/web-lab13-books/actions/workflows/ci.yml/badge.svg)](https://github.com/amardupovac-ibu/web-lab13-books/actions/workflows/ci.yml)

**Live:** https://web-lab13-books.onrender.com

Book Finder searches the Open Library catalog by title or author and shows a book's title, author, publication year and edition count. The page calls our PHP endpoint, which requests the public API and returns a smaller JSON response. No API key is required.

## Run locally

Requirements: PHP 8.3 or later with cURL, Composer and the extensions required by PHPUnit.

```bash
composer install
php -S localhost:8000 -t public
```

Open http://localhost:8000 in the browser.

Run the six unit tests in a separate terminal:

```bash
composer test
```

## API endpoints

- `GET /api/books.php?q=dune` — searches the catalog; returns a JSON object with `total` and `books`.
- `GET /api/health.php` — returns the service status and the first seven characters of the deployed commit SHA (or `local`).

## How it works

- `public/js/app.js` sends a request to our PHP backend and renders its JSON response.
- `public/api/books.php` validates the query and uses `src/OpenLibraryClient.php` to contact Open Library.
- `src/BookSearch.php` converts the raw API response into the information used by the page.
- `tests/BookSearchTest.php` tests the pure functions with manually created input. Tests never call Open Library.

## Deployment

- GitHub Actions runs syntax checks and PHPUnit on pushes to `main` and on pull requests.
- Render builds the Dockerfile from `main`. Configure Auto-Deploy to **After CI Checks Pass** before doing the deliberate failure experiment.
- `/api/health.php` reports which commit is currently live.

## Red run (not deployed)

<!-- Complete this section ONLY after performing Task 5 with a real failed GitHub Actions run. -->
- Failed CI run: https://github.com/amardupovac-ibu/web-lab13-books/actions/runs/52771085269
- Commit live before and after the failed run: f024491
- After restoring the test, verify that the green commit is deployed using the health endpoint.

## Data source

Open Library Search API: https://openlibrary.org/dev/docs/api/search



