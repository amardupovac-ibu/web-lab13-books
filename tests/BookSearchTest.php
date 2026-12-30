<?php

declare(strict_types=1);

namespace Tests;

use App\BookSearch;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class BookSearchTest extends TestCase
{
    public function test_summarize_normal_api_response(): void
    {
        $raw = [
            'numFound' => 42,
            'docs' => [[
                'title' => 'Dune',
                'author_name' => ['Frank Herbert'],
                'first_publish_year' => 1965,
                'edition_count' => 12,
                'key' => '/works/OL893414W',
                'irrelevant_field' => 'not returned to the frontend',
            ]],
        ];

        $this->assertSame([
            'total' => 43,
            'books' => [[
                'title' => 'Dune',
                'author' => 'Frank Herbert',
                'year' => 1965,
                'editions' => 12,
                'url' => 'https://openlibrary.org/works/OL893414W',
            ]],
        ], BookSearch::summarize($raw));
    }

    public function test_summarize_empty_search_results(): void
    {
        $this->assertSame(
            ['total' => 0, 'books' => []],
            BookSearch::summarize(['numFound' => 0, 'docs' => []])
        );
    }

    public function test_summarize_handles_missing_optional_fields(): void
    {
        $raw = [
            'num_found' => 1,
            'docs' => [
                ['title' => 'An old book'],
                ['author_name' => ['No title']],
            ],
        ];

        $this->assertSame([
            'total' => 1,
            'books' => [[
                'title' => 'An old book',
                'author' => 'Unknown author',
                'year' => null,
                'editions' => null,
                'url' => null,
            ]],
        ], BookSearch::summarize($raw));
    }

    public function test_summarize_rejects_malformed_api_response(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BookSearch::summarize(['error' => 'bad response']);
    }

    public function test_validate_query_trims_whitespace(): void
    {
        $this->assertSame('Frank Herbert', BookSearch::validateQuery('  Frank Herbert  '));
    }

    public function test_validate_query_rejects_too_short_input(): void
    {
        $this->expectException(InvalidArgumentException::class);
        BookSearch::validateQuery(' ');
    }
}
