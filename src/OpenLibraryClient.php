<?php

declare(strict_types=1);

namespace App;

use RuntimeException;

/** The only class that contacts the public Open Library API. */
class OpenLibraryClient
{
    private const URL = 'https://openlibrary.org/search.json';

    public function search(string $query): array
    {
        $url = self::URL . '?' . http_build_query([
            'q' => $query,
            'fields' => 'key,title,author_name,first_publish_year,edition_count',
            'limit' => 8,
        ]);

        $curl = curl_init($url);
        if ($curl === false) {
            throw new RuntimeException('Could not initialize the book search.');
        }

        try {
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT => 20,
                CURLOPT_HTTPHEADER => ['Accept: application/json'],
                CURLOPT_USERAGENT => 'BookFinderLab/1.0 (IT 2001 student project)',
            ]);

            $body = curl_exec($curl);
            $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

            if ($body === false || $status !== 200) {
                throw new RuntimeException('Open Library is temporarily unavailable. Please try again.');
            }

            $data = json_decode($body, true);
            if (!is_array($data)) {
                throw new RuntimeException('Open Library returned an invalid response.');
            }

            return $data;
        } finally {
            curl_close($curl);
        }
    }
}
