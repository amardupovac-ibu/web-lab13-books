<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

/** Pure functions: no network, filesystem or database access needed. */
class BookSearch
{
    public static function validateQuery(mixed $input): string
    {
        if (!is_string($input)) {
            throw new InvalidArgumentException('Enter a book title or author.');
        }

        $query = trim($input);
        if (!preg_match('/^.{2,100}$/u', $query) || preg_match('/\p{Cc}/u', $query)) {
            throw new InvalidArgumentException('The search must contain 2 to 100 characters.');
        }
        return $query;
    }

    public static function summarize(array $raw): array
    {
        if (!isset($raw['docs']) || !is_array($raw['docs'])) {
            throw new InvalidArgumentException('The API response does not contain book results.');
        }

        $books = [];
        foreach ($raw['docs'] as $doc) {
            if (!is_array($doc) || !is_string($doc['title'] ?? null) || trim($doc['title']) === '') {
                continue;
            }

            $authors = is_array($doc['author_name'] ?? null)
                ? array_values(array_filter($doc['author_name'], fn ($name) => is_string($name) && trim($name) !== ''))
                : [];

            $key = $doc['key'] ?? '';
            $workId = is_string($key) && preg_match('~^(?:/works/)?(OL[0-9]+W)$~', $key, $matches)
                ? $matches[1]
                : null;

            $books[] = [
                'title' => trim($doc['title']),
                'author' => $authors ? implode(', ', $authors) : 'Unknown author',
                'year' => is_int($doc['first_publish_year'] ?? null) ? $doc['first_publish_year'] : null,
                'editions' => is_int($doc['edition_count'] ?? null) ? $doc['edition_count'] : null,
                'url' => $workId ? 'https://openlibrary.org/works/' . $workId : null,
            ];

            if (count($books) === 8) {
                break;
            }
        }

        $total = $raw['numFound'] ?? $raw['num_found'] ?? count($books);

        return [
            'total' => is_int($total) && $total >= 0 ? $total : count($books),
            'books' => $books,
        ];
    }
}
